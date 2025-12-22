import re, textwrap
pages_text = '''
Home
All Tools
Categories
New Tools
Popular Tools
Trending Tools
Explore Tools
Tool of the Day
Recently Used
Most Converted
Short Link
API (Developers)
Login
Register
Dashboard (User)
My Conversions
Saved Tools
Favorites
Changelog
Status
Profile
Account Settings
Security Settings
Two-Factor Authentication
Activity Log
Sessions
Notifications
Usage Limits
Data Export
Delete Account
Short Link Landing
Redirect /x/{code}
My Short Links
Create Short Link
Edit Short Link
Short Link Analytics
QR Code for Short Link
Bulk Shorten Links
Link Expiration
Password Protected Links
UTM Builder
API Keys
Pause/Resume Link
PDF to Word
Word to PDF
PDF to JPG
JPG to PDF
PDF to PNG
PNG to PDF
PDF to TXT
TXT to PDF
PDF to PPTX
PPTX to PDF
PDF to Excel
Excel to PDF
Merge PDF
Split PDF
Compress PDF
Protect PDF
Unlock PDF
Rotate PDF
Reorder PDF Pages
Remove PDF Pages
Extract PDF Pages
Add Watermark to PDF
Remove Watermark
Add Page Numbers
Crop PDF
PDF Metadata Viewer
Edit PDF Metadata
PDF Size Reducer
PDF Repair
OCR PDF
Scan to PDF
PDF to PDF/A
PDF/A Validator
JPG to PNG
PNG to JPG
JPG to WEBP
WEBP to JPG
PNG to WEBP
WEBP to PNG
HEIC to JPG
SVG to PNG
PNG to SVG
Image to PDF
PDF to Images
Resize Image
Compress Image
Crop Image
Rotate Image
Flip Image
Convert Image to ICO
Background Remover
Blur Image
Sharpen Image
Add Text to Image
Add Watermark to Image
Image Metadata Viewer
Remove EXIF Metadata
Color Picker from Image
Image to Base64
Base64 to Image
Create Thumbnail
Image Upscaler
Audio Converter
MP3 Converter
WAV Converter
AAC Converter
OGG Converter
M4A Converter
FLAC Converter
Audio Compressor
Trim Audio
Merge Audio
Audio Speed Changer
Audio Volume Booster
Voice Recorder Online
Audio to Text
Video Converter
MP4 Converter
MOV Converter
AVI Converter
MKV Converter
WEBM Converter
GIF Maker
GIF to MP4
Compress Video
Trim Video
Merge Video
Extract Audio from Video
Video to MP3
Add Subtitles
Remove Audio from Video
Video Speed Controller
Video Resizer
Video to Images
Video Thumbnail Generator
DOCX to PDF
PDF to DOCX
DOCX to TXT
TXT to DOCX
DOCX to HTML
HTML to DOCX
PPTX to PDF
PDF to PPTX
XLSX to PDF
PDF to XLSX
CSV to XLSX
XLSX to CSV
CSV to JSON
JSON to CSV
Unit Converter
Length Converter
Weight Converter
Temperature Converter
Area Converter
Volume Converter
Speed Converter
Pressure Converter
Energy Converter
Power Converter
Data Size Converter
Currency Converter
Time Converter
Date Converter
Age Calculator
Percentage Calculator
Tip Calculator
Loan Calculator
VAT Calculator
BMI Calculator
JSON Formatter
JSON Minifier
JSON to XML
XML to JSON
CSV to JSON
JSON to CSV
YAML to JSON
JSON to YAML
Base64 Encode
Base64 Decode
URL Encode
URL Decode
HTML Encode
HTML Decode
JWT Decoder
JWT Generator
SHA256 Generator
MD5 Generator
UUID Generator
Random String Generator
Password Generator
QR Code Generator
QR Code Scanner
Color Converter
Regex Tester
Text Diff Checker
Lorem Ipsum Generator
Crypto Converter
Crypto to Fiat
Fiat to Crypto
Live Crypto Prices
Crypto Calculator
Historical Price Converter
Average Buy Price Calculator
DCA Calculator
Market Cap Rank
Dominance Calculator
Volume Tracker
Volatility Calculator
Fear & Greed Index
Correlation Calculator
Profit & Loss Calculator
ROI Calculator
Break-even Calculator
Trading Fee Calculator
Tax Estimator
Portfolio Performance
Wallet Address Validator
Address Type Detector
ENS Resolver
BTC Address Checker
ETH Address Checker
Wallet Balance Checker
Blockchain Explorer
Transaction Hash Checker
Gas Fee Calculator ETH
Gas Fee Calculator BSC
Gas Fee Calculator Polygon
Network Fee Estimator
Block Height Tracker
Mining Profit Calculator
Hashrate Converter
ASIC Profit Estimator
Staking Rewards Calculator
APR to APY Converter
Compound Staking Calculator
Seed Phrase Validator
Private Key Checker
Vanity Address Estimator
Scam Token Checker
Contract Address Checker
Token Unit Converter
Token Supply Calculator
Token Price from Market Cap
Slippage Calculator
Liquidity Calculator
Bitcoin Tools
Ethereum Tools
USDT Tools
BNB Tools
Solana Tools
TRON Tools
Polygon Tools
Arbitrum Tools
Optimism Tools
Bulk Image Converter
Bulk PDF Converter
Bulk Audio Converter
Bulk Video Converter
Bulk Crypto Calculator
Bulk URL Shortener
AI OCR
AI Text Summarizer
AI Grammar Checker
AI Paraphraser
AI SEO Title Generator
AI Meta Description Generator
Global Analytics
Tool Usage Stats
Conversion Stats
Country Stats
Device Stats
About
How It Works
FAQ
Blog
Contact
Report a Bug
Request a Tool
Privacy Policy
Terms of Service
Cookie Policy
DMCA
Crypto Disclaimer
Disclaimer (General)
Acceptable Use Policy
'''

pages = [line.strip() for line in pages_text.split('\n') if line.strip()]

def slugify(name: str) -> str:
    slug = re.sub(r"[^a-zA-Z0-9]+", "-", name).strip('-').lower()
    return slug or "page"

seen = {}
entries = []
for title in pages:
    base = slugify(title)
    slug = base
    i = 2
    while slug in seen:
        slug = f"{base}-{i}"
        i += 1
    seen[slug] = title
    entries.append((slug + ".php", title))

with open("template.php", "w", encoding="utf-8") as f:
    f.write("""<?php\nfunction render_page($title, $description) {\n    $slug = strtolower(preg_replace('/[^a-z0-9]+/', '-', $title));\n    $slug = trim($slug, '-');\n    $canonical = 'https://example.com/' . ($slug ? $slug : 'index');\n?>\n<!doctype html>\n<html lang=\"en\">\n<head>\n  <meta charset=\"UTF-8\" />\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\" />\n  <title><?php echo htmlspecialchars($title); ?> | Tool Suite</title>\n  <meta name=\"description\" content=\"<?php echo htmlspecialchars($description); ?>\" />\n  <link rel=\"canonical\" href=\"<?php echo $canonical; ?>\" />\n  <meta property=\"og:title\" content=\"<?php echo htmlspecialchars($title); ?>\" />\n  <meta property=\"og:description\" content=\"<?php echo htmlspecialchars($description); ?>\" />\n  <meta property=\"og:type\" content=\"website\" />\n  <meta name=\"robots\" content=\"index, follow\" />\n  <link rel=\"stylesheet\" href=\"style.css\" />\n</head>\n<body>\n  <header class=\"site-header\">\n    <div class=\"logo\">Tool Suite</div>\n    <div class=\"tagline\">Fast, SEO-friendly utility pages</div>\n  </header>\n  <main class=\"content\">\n    <h1><?php echo htmlspecialchars($title); ?></h1>\n    <p class=\"lede\"><?php echo htmlspecialchars($description); ?></p>\n    <section class=\"cta\">\n      <a class=\"button\" href=\"/#tools\">Browse more tools</a>\n      <a class=\"button secondary\" href=\"/contact.php\">Contact support</a>\n    </section>\n  </main>\n  <footer class=\"site-footer\">\n    <p>Made for quick conversions and shortcuts. All pages are lightweight and indexable.</p>\n  </footer>\n</body>\n</html>\n<?php }\n?>\n""")

with open("style.css", "w", encoding="utf-8") as f:
    f.write(textwrap.dedent("""
:root {
  --bg: #0f172a;
  --card: #111827;
  --accent: #06b6d4;
  --accent-strong: #0891b2;
  --text: #e2e8f0;
  --muted: #94a3b8;
  --border: #1f2937;
  --radius: 12px;
  --shadow: 0 12px 40px rgba(0, 0, 0, 0.35);
  font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
}
* { box-sizing: border-box; }
body {
  margin: 0;
  background: radial-gradient(circle at 20% 20%, rgba(6, 182, 212, 0.12), transparent 28%),
              radial-gradient(circle at 80% 0%, rgba(8, 145, 178, 0.18), transparent 36%),
              var(--bg);
  color: var(--text);
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}
.site-header {
  padding: 28px 24px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: rgba(15, 23, 42, 0.75);
  backdrop-filter: blur(8px);
  position: sticky;
  top: 0;
  border-bottom: 1px solid var(--border);
  z-index: 10;
}
.logo {
  font-size: 24px;
  font-weight: 700;
  letter-spacing: 0.5px;
}
.tagline {
  color: var(--muted);
  font-size: 14px;
}
.content {
  max-width: 880px;
  margin: 72px auto 40px;
  background: linear-gradient(135deg, rgba(17, 24, 39, 0.94), rgba(15, 23, 42, 0.92));
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 48px;
  box-shadow: var(--shadow);
}
h1 {
  margin-top: 0;
  font-size: 36px;
  letter-spacing: -0.5px;
}
.lede {
  color: var(--muted);
  font-size: 18px;
  line-height: 1.6;
}
.cta {
  margin-top: 28px;
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
}
.button {
  padding: 12px 18px;
  background: var(--accent);
  color: #041019;
  border-radius: 10px;
  text-decoration: none;
  font-weight: 600;
  transition: transform 0.1s ease, background 0.2s ease;
}
.button:hover { background: var(--accent-strong); transform: translateY(-1px); }
.button.secondary { background: transparent; border: 1px solid var(--border); color: var(--text); }
.site-footer {
  margin: 0 auto 32px;
  max-width: 880px;
  color: var(--muted);
  font-size: 14px;
  padding: 0 24px;
}
@media (max-width: 640px) {
  .content { margin: 40px 16px; padding: 32px; }
  h1 { font-size: 28px; }
}
"""))

for filename, title in entries:
    desc = f"Discover the {title} page with optimized metadata and clean layout for quick access."
    with open(filename, "w", encoding="utf-8") as f:
        f.write("""<?php\nrequire_once __DIR__ . '/template.php';\nrender_page('""" + title + """', '""" + desc + """');\n?>\n""")

print(f"Generated {len(entries)} pages")
