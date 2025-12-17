const fs = require('fs');
const fsPromises = require('fs/promises');
const path = require('path');
const fetch = require('node-fetch');
const { HttpsProxyAgent } = require('https-proxy-agent');
const maxmind = require('maxmind');
const puppeteer = require('puppeteer-extra');
const StealthPlugin = require('puppeteer-extra-plugin-stealth');

puppeteer.use(StealthPlugin());

const DEFAULT_USER_DATA_DIR = path.resolve(process.env.USER_DATA_DIR || './browser_profile');
const PROXY_URL = process.env.PROXY_URL;
const GEOIP_DB_PATH = process.env.GEOIP_DB_PATH || path.resolve('./GeoLite2-City.mmdb');
const NOMINATIM_URL = process.env.NOMINATIM_URL || 'https://nominatim.openstreetmap.org/reverse';
const OUTPUT_PATH = path.resolve('./data/address.json');

if (!PROXY_URL) {
  console.error('Please provide a proxy URL in the PROXY_URL environment variable (e.g. http://user:pass@host:port).');
  process.exit(1);
}

async function cleanUserDataDir(userDataDir) {
  if (!fs.existsSync(userDataDir)) {
    await fsPromises.mkdir(userDataDir, { recursive: true });
    return;
  }

  const entries = await fsPromises.readdir(userDataDir, { withFileTypes: true });
  const removals = entries.filter((entry) => entry.name !== 'Extensions');

  await Promise.all(
    removals.map((entry) =>
      fsPromises.rm(path.join(userDataDir, entry.name), { recursive: true, force: true })
    )
  );
}

async function fetchIp(proxyUrl) {
  const agent = new HttpsProxyAgent(proxyUrl);
  const response = await fetch('https://api.ipify.org?format=json', { agent });

  if (!response.ok) {
    throw new Error(`Failed to fetch IP address through proxy: ${response.status} ${response.statusText}`);
  }

  const data = await response.json();
  return data.ip;
}

async function lookupLocation(ipAddress) {
  if (!fs.existsSync(GEOIP_DB_PATH)) {
    throw new Error(
      `GeoLite2 database not found at ${GEOIP_DB_PATH}. Download a City mmdb file from MaxMind and set GEOIP_DB_PATH.`
    );
  }

  const lookup = await maxmind.open(GEOIP_DB_PATH);
  const result = lookup.get(ipAddress);

  if (!result || !result.location) {
    throw new Error(`No location data found for IP ${ipAddress}.`);
  }

  const { latitude, longitude } = result.location;
  return { latitude, longitude, city: result.city?.names?.en, country: result.country?.names?.en };
}

async function reverseGeocode({ latitude, longitude }) {
  const url = new URL(NOMINATIM_URL);
  url.searchParams.set('format', 'jsonv2');
  url.searchParams.set('lat', String(latitude));
  url.searchParams.set('lon', String(longitude));

  const response = await fetch(url.href, {
    headers: {
      'User-Agent': 'puppeteer-proxy-education-script/1.0'
    }
  });

  if (!response.ok) {
    throw new Error(`Nominatim lookup failed: ${response.status} ${response.statusText}`);
  }

  const body = await response.json();
  return {
    displayName: body.display_name,
    address: body.address,
    raw: body
  };
}

async function saveAddressInfo(payload) {
  await fsPromises.mkdir(path.dirname(OUTPUT_PATH), { recursive: true });
  await fsPromises.writeFile(OUTPUT_PATH, JSON.stringify(payload, null, 2), 'utf8');
}

async function launchBrowser({ proxyUrl, userDataDir, addressInfo }) {
  const browser = await puppeteer.launch({
    headless: false,
    userDataDir,
    args: [
      `--proxy-server=${proxyUrl}`,
      '--disable-features=WebRtcHideLocalIpsWithMdns',
      '--no-sandbox'
    ]
  });

  const page = await browser.newPage();

  await page.evaluateOnNewDocument(() => {
    const block = () => {
      throw new Error('WebRTC is disabled for this session.');
    };

    ['RTCPeerConnection', 'webkitRTCPeerConnection'].forEach((key) => {
      Object.defineProperty(window, key, { get: block });
    });

    if (navigator.mediaDevices) {
      navigator.mediaDevices.getUserMedia = block;
    }
  });

  await page.goto('https://www.google.com', { waitUntil: 'domcontentloaded' });

  const infoPage = await browser.newPage();
  await infoPage.setContent(buildInfoHtml(addressInfo));
  await infoPage.bringToFront();
}

function buildInfoHtml({ ip, geo, address }) {
  const addressLines = address?.address
    ? Object.entries(address.address)
        .map(([key, value]) => `<div><strong>${key}</strong>: ${value}</div>`)
        .join('')
    : '<div>No address components available.</div>';

  return `
    <html>
      <head>
        <style>
          body { font-family: Arial, sans-serif; padding: 24px; background: #0f172a; color: #e2e8f0; }
          h1 { margin-top: 0; }
          .card { background: #1e293b; padding: 16px; border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.25); }
          .section { margin-bottom: 16px; }
          code { background: #0b1220; padding: 2px 6px; border-radius: 4px; }
        </style>
      </head>
      <body>
        <div class="card">
          <h1>Session Details</h1>
          <div class="section">Public IP via proxy: <code>${ip}</code></div>
          <div class="section">Approximate coordinates: <code>${geo.latitude.toFixed(4)}, ${geo.longitude.toFixed(4)}</code></div>
          <div class="section">City/Country: <code>${geo.city || 'Unknown'}, ${geo.country || 'Unknown'}</code></div>
          <div class="section">
            <h3>Full address (Nominatim)</h3>
            <div>${address.displayName || 'Address unavailable'}</div>
            <div style="margin-top: 8px;">${addressLines}</div>
          </div>
        </div>
      </body>
    </html>
  `;
}

async function main() {
  await cleanUserDataDir(DEFAULT_USER_DATA_DIR);

  console.log('Fetching IP via proxy...');
  const ip = await fetchIp(PROXY_URL);
  console.log(`Detected IP: ${ip}`);

  console.log('Looking up GeoLite2 location...');
  const geo = await lookupLocation(ip);

  console.log('Reverse geocoding with Nominatim...');
  const address = await reverseGeocode(geo);

  const summary = { ip, geo, address };
  await saveAddressInfo(summary);
  console.log(`Address data saved to ${OUTPUT_PATH}`);

  console.log('Launching browser with stealth settings and proxy...');
  await launchBrowser({ proxyUrl: PROXY_URL, userDataDir: DEFAULT_USER_DATA_DIR, addressInfo: summary });
}

main().catch((error) => {
  console.error(error);
  process.exit(1);
});
