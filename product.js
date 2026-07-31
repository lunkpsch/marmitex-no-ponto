import os
import re
import urllib.request
import urllib.parse
from urllib.error import URLError

BASE_URL = "https://marmitexnoponto.delivery"
DEST_DIR = r"C:\Users\YSG\.gemini\antigravity\scratch\marmitex_landing"

PAGES = {
    "index.html": "",
    "shop/681aaff4852ac923b1bcabfb/cart.html": "shop/681aaff4852ac923b1bcabfb/cart.html",
    "shop/681aaff4852ac923b1bcabfb/terms.html": "shop/681aaff4852ac923b1bcabfb/terms.html",
    "shop/681aaff4852ac923b1bcabfb/checkout/index.html": "shop/681aaff4852ac923b1bcabfb/checkout/",
    "payment/681aaff4852ac923b1bcabfb/682519bb15bf50c6ee011ebb/index.html": "payment/681aaff4852ac923b1bcabfb/682519bb15bf50c6ee011ebb/index.html",
    "entrega/index.html": "entrega",
    "pagamento/index.html": "pagamento",
    "obrigado/index.html": "obrigado",
}

# 8 Products from product.js
PRODUCT_IDS = [
    "687ea04cfcc65d99d7010c5e",
    "687ea04cfcc65d99d7010c61",
    "687ea04cfcc65d99d7010c64",
    "687ea04cfcc65d99d7010c67",
    "687ea04cfcc65d99d7010c6a",
    "687ea04cfcc65d99d7010c6d",
    "687ea04cfcc65d99d7010c70",
    "687ea04cfcc65d99d7010c73"
]

for p_id in PRODUCT_IDS:
    local_path = f"product/687ea04cfcc65d99d7010c56/687ea04cfcc65d99d7010c5a/{p_id}/index.htm"
    PAGES[local_path] = f"product/687ea04cfcc65d99d7010c56/687ea04cfcc65d99d7010c5a/{p_id}/index.htm"

headers = {
    'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36'
}

def make_request(url):
    req = urllib.request.Request(url, headers=headers)
    try:
        with urllib.request.urlopen(req, timeout=15) as response:
            return response.read()
    except URLError as e:
        print(f"Error requesting {url}: {e}")
        return None

def save_file(data, relative_path):
    full_path = os.path.join(DEST_DIR, relative_path.replace('/', os.sep))
    os.makedirs(os.path.dirname(full_path), exist_ok=True)
    with open(full_path, 'wb') as f:
        f.write(data)
    print(f"Saved: {relative_path}")

def clean_filename(url_path):
    # Remove query string parameters and sanitise
    path = url_path.split('?')[0]
    # Keep only filename part or clean path
    parts = path.split('/')
    filename = parts[-1]
    # replace invalid characters
    filename = re.sub(r'[^\w\.\-]', '_', filename)
    if not filename:
        filename = "index.html"
    return filename

downloaded_assets = {}

def get_depth(relative_path):
    # Number of slashes in path determines depth
    norm_path = relative_path.strip('/')
    if not norm_path:
        return 0
    return norm_path.count('/')

def resolve_relative_dir(depth, folder_name):
    prefix = "../" * depth
    return f"{prefix}{folder_name}/"

def download_and_replace_assets(html_content, page_path):
    depth = get_depth(page_path)
    content_str = html_content.decode('utf-8', errors='ignore')
    
    # 1. Download stylesheets
    css_links = re.findall(r'href=["\']([^"\']+\.css(?:\?[^"\']*)?)["\']', content_str)
    for link in css_links:
        clean_link = link.split('?')[0]
        if clean_link.startswith('http'):
            # Skip CDN fonts or external absolute css
            if 'fonts.googleapis.com' in clean_link or 'cloudflare' in clean_link:
                continue
            asset_url = clean_link
        else:
            # resolve relative to page_path or root
            asset_url = urllib.parse.urljoin(f"{BASE_URL}/{page_path}", link)
        
        filename = clean_filename(clean_link)
        local_asset_path = f"css/{filename}"
        
        if local_asset_path not in downloaded_assets:
            print(f"Downloading CSS from: {asset_url}")
            data = make_request(asset_url)
            if data:
                # Resolve urls inside CSS files too
                css_str = data.decode('utf-8', errors='ignore')
                # download css fonts/images
                css_urls = re.findall(r'url\([\'"]?([^\'")]+\.(?:woff2|woff|ttf|eot|svg|png|jpg|jpeg|webp))[\'"]?\)', css_str)
                for css_url in css_urls:
                    if not css_url.startswith('http') and not css_url.startswith('data:'):
                        # resolve relative to the css file path in the original website
                        orig_css_dir = os.path.dirname(clean_link)
                        full_font_url = urllib.parse.urljoin(f"{BASE_URL}/{orig_css_dir}/", css_url)
                        font_filename = clean_filename(css_url)
                        font_local_path = f"css/{font_filename}"
                        if font_local_path not in downloaded_assets:
                            print(f"Downloading font/image from CSS: {full_font_url}")
                            font_data = make_request(full_font_url)
                            if font_data:
                                save_file(font_data, font_local_path)
                                downloaded_assets[font_local_path] = True
                        # Replace in css content
                        css_str = css_str.replace(css_url, font_filename)
                
                save_file(css_str.encode('utf-8'), local_asset_path)
                downloaded_assets[local_asset_path] = True
        
        relative_replacement = resolve_relative_dir(depth, 'css') + filename
        content_str = content_str.replace(link, relative_replacement)

    # 2. Download scripts
    js_links = re.findall(r'src=["\']([^"\']+\.js(?:\?[^"\']*)?)["\']', content_str)
    for link in js_links:
        clean_link = link.split('?')[0]
        if clean_link.startswith('http'):
            if 'utmify' in clean_link or 'google' in clean_link or 'qrcode' in clean_link:
                continue
            asset_url = clean_link
        else:
            asset_url = urllib.parse.urljoin(f"{BASE_URL}/{page_path}", link)
            
        filename = clean_filename(clean_link)
        local_asset_path = f"js/{filename}"
        
        if local_asset_path not in downloaded_assets:
            print(f"Downloading JS from: {asset_url}")
            data = make_request(asset_url)
            if data:
                save_file(data, local_asset_path)
                downloaded_assets[local_asset_path] = True
        
        relative_replacement = resolve_relative_dir(depth, 'js') + filename
        content_str = content_str.replace(link, relative_replacement)

    # 3. Download images
    img_links = re.findall(r'src=["\']([^"\']+\.(?:png|jpg|jpeg|gif|webp|svg|ico)(?:\?[^"\']*)?)["\']', content_str)
    img_bg_links = re.findall(r'background-image:\s*url\(["\']?([^"\'\)]+\.(?:png|jpg|jpeg|gif|webp|svg|ico)(?:\?[^"\']*)?)["\']?\)', content_str)
    
    all_imgs = list(set(img_links + img_bg_links))
    for link in all_imgs:
        clean_link = link.split('?')[0]
        if clean_link.startswith('http'):
            # Skip external/analytics if any, but grab ibb.co ones or standard images
            if 'analytics' in clean_link or 'doubleclick' in clean_link:
                continue
            asset_url = clean_link
        else:
            asset_url = urllib.parse.urljoin(f"{BASE_URL}/{page_path}", link)
            
        filename = clean_filename(clean_link)
        local_asset_path = f"images/{filename}"
        
        if local_asset_path not in downloaded_assets:
            print(f"Downloading image from: {asset_url}")
            data = make_request(asset_url)
            if data:
                save_file(data, local_asset_path)
                downloaded_assets[local_asset_path] = True
        
        relative_replacement = resolve_relative_dir(depth, 'images') + filename
        content_str = content_str.replace(link, relative_replacement)
        
    return content_str.encode('utf-8')

# Run the download process
def main():
    print("Starting download of pages and assets...")
    
    # Also fetch product.js directly to the root
    product_js_url = f"{BASE_URL}/product.js"
    product_js_data = make_request(product_js_url)
    if product_js_data:
        save_file(product_js_data, "product.js")
    
    for page_path, remote_path in PAGES.items():
        full_remote_url = f"{BASE_URL}/{remote_path}"
        print(f"\n--- Downloading Page: {full_remote_url} ---")
        html_data = make_request(full_remote_url)
        if html_data:
            processed_html = download_and_replace_assets(html_data, page_path)
            
            # Post-processing fixes for checkout endpoints and tracking
            html_str = processed_html.decode('utf-8', errors='ignore')
            
            # Replace /getPayment.php and /verifyPayment.php with root-relative paths
            depth = get_depth(page_path)
            prefix = "../" * depth
            
            html_str = html_str.replace('"/getPayment.php"', f'"{prefix}getPayment.php"')
            html_str = html_str.replace('"/verifyPayment.php', f'"{prefix}verifyPayment.php')
            html_str = html_str.replace('"/antibot.php"', f'"{prefix}antibot.php"')
            html_str = html_str.replace("'/getPayment.php'", f"'{prefix}getPayment.php'")
            html_str = html_str.replace("'/verifyPayment.php", f"'{prefix}verifyPayment.php")
            html_str = html_str.replace("'/antibot.php'", f"'{prefix}antibot.php'")
            
            # Dummy out active-users tracking script intervals to avoid errors
            html_str = re.sub(
                r'endpoint:\s*["\']/api/shop/active-users/new-user["\']',
                r'endpoint: "#"',
                html_str
            )
            html_str = re.sub(
                r'endpoint:\s*["\']/api/shop/[^/]+/active-users/new-user["\']',
                r'endpoint: "#"',
                html_str
            )
            html_str = re.sub(
                r'navigator\.sendBeacon\(\s*[`"\']/api/shop/[^`"\']+/end-user`?["\']',
                r'console.log("beacon dummy")',
                html_str
            )
            
            save_file(html_str.encode('utf-8'), page_path)
            
    print("\nDownload process completed successfully!")

if __name__ == "__main__":
    main()
