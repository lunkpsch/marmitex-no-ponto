import os
import shutil
import re

ROOT_DIR = r"C:\Users\YSG\.gemini\antigravity\scratch\marmitex_landing"

def copy_js_fallbacks():
    js_dir = os.path.join(ROOT_DIR, "js")
    
    # Define mapping of original js files to their HTTrack renamed counterparts
    mappings = {
        "jquery.min.js": ["jquery-25.js", "jquery-26.js"],
        "deliveryProduto.js": ["deliveryProduto-25.js", "deliveryProduto-26.js"],
        "all.js": ["all-25.js", "all-26.js"],
        "jquery-mask.js": ["jquery-mask-25.js", "jquery-mask-26.js"],
        "sweetalert.min.js": ["sweetalert.min-25.js", "sweetalert.min-26.js"],
        "latest.js": ["latest-25.js", "latest-26.js"]
    }
    
    for src, dests in mappings.items():
        src_path = os.path.join(js_dir, src)
        if os.path.exists(src_path):
            for dest in dests:
                dest_path = os.path.join(js_dir, dest)
                shutil.copy2(src_path, dest_path)
                print(f"Copied {src} to {dest}")
        else:
            print(f"Warning: Source JS file not found: {src_path}")
            
    # Also replicate the /scripts/utms/ directory structure under root
    utms_dir = os.path.join(ROOT_DIR, "scripts", "utms")
    os.makedirs(utms_dir, exist_ok=True)
    src_latest = os.path.join(js_dir, "latest.js")
    if os.path.exists(src_latest):
        shutil.copy2(src_latest, os.path.join(utms_dir, "latest.js"))
        shutil.copy2(src_latest, os.path.join(utms_dir, "latest-25.js"))
        shutil.copy2(src_latest, os.path.join(utms_dir, "latest-26.js"))
        print("Copied latest.js to scripts/utms/ folder structure")

def get_relative_prefix(depth):
    return "../" * depth

def fix_html_paths():
    # Recursively find all HTML files and process them
    for root, dirs, files in os.walk(ROOT_DIR):
        for file in files:
            if file.endswith((".html", ".htm")):
                file_path = os.path.join(root, file)
                # Calculate depth relative to ROOT_DIR
                rel_dir = os.path.relpath(root, ROOT_DIR)
                if rel_dir == ".":
                    depth = 0
                else:
                    depth = rel_dir.count(os.sep) + 1
                
                prefix = get_relative_prefix(depth)
                
                print(f"Processing: {os.path.relpath(file_path, ROOT_DIR)} (depth={depth}, prefix='{prefix}')")
                
                with open(file_path, 'r', encoding='utf-8', errors='ignore') as f:
                    content = f.read()
                
                # Replace absolute-like endpoints
                content = content.replace('"/getPayment.php"', f'"{prefix}getPayment.php"')
                content = content.replace("'/getPayment.php'", f"'{prefix}getPayment.php'")
                
                content = content.replace('"/verifyPayment.php"', f'"{prefix}verifyPayment.php"')
                content = content.replace("'/verifyPayment.php'", f"'{prefix}verifyPayment.php'")
                # Handle query parameters variation in verifyPayment
                content = content.replace('"/verifyPayment.php?', f'"{prefix}verifyPayment.php?')
                content = content.replace("'/verifyPayment.php?", f"'{prefix}verifyPayment.php?")
                content = content.replace('`/verifyPayment.php?', f'`{prefix}verifyPayment.php?')
                
                content = content.replace('"/antibot.php"', f'"{prefix}antibot.php"')
                content = content.replace("'/antibot.php'", f"'{prefix}antibot.php'")
                
                content = content.replace('"/product.js"', f'"{prefix}product.js"')
                content = content.replace("'/product.js'", f"'{prefix}product.js'")
                
                # Replace any absolute root references like src="/js/..." or href="/css/..."
                content = re.sub(r'src=["\']/js/([^"\']+)["\']', rf'src="{prefix}js/\1"', content)
                content = re.sub(r'href=["\']/css/([^"\']+)["\']', rf'href="{prefix}css/\1"', content)
                content = re.sub(r'src=["\']/images/([^"\']+)["\']', rf'src="{prefix}images/\1"', content)
                content = re.sub(r'href=["\']/images/([^"\']+)["\']', rf'href="{prefix}images/\1"', content)
                content = re.sub(r'url\(["\']?/images/([^"\']+)["\']?\)', rf'url("{prefix}images/\1")', content)
                
                # Specifically replace Reclame Aqui and iframe images in checkout / payment
                content = content.replace('src="/images/logo-reclameaqui-mobile.svg"', f'src="{prefix}images/logo-reclameaqui-mobile.svg"')
                content = content.replace('src="/images/review-1.jpg"', f'src="{prefix}images/review-1.jpg"')
                content = content.replace('src="/images/review-2.png"', f'src="{prefix}images/review-2.png"')
                content = content.replace('src="/images/verified-check-svgrepo-com.svg"', f'src="{prefix}images/verified-check-svgrepo-com.svg"')
                content = content.replace('src="/images/normal.jpg"', f'src="{prefix}images/normal.jpg"')
                content = content.replace('src="/images/zero.jpg"', f'src="{prefix}images/zero.jpg"')
                content = content.replace('o-image="/images/normal.jpg"', f'o-image="{prefix}images/normal.jpg"')
                content = content.replace('o-image="/images/zero.jpg"', f'o-image="{prefix}images/zero.jpg"')
                
                # Fix terms / privacy policy absolute links if any
                content = content.replace('href="/shop/681aaff4852ac923b1bcabfb/terms.html"', f'href="{prefix}shop/681aaff4852ac923b1bcabfb/terms.html"')
                content = content.replace('href="/shop/681aaff4852ac923b1bcabfb/checkout"', f'href="{prefix}shop/681aaff4852ac923b1bcabfb/checkout/"')
                content = content.replace('href="/shop/681aaff4852ac923b1bcabfb/cart.html"', f'href="{prefix}shop/681aaff4852ac923b1bcabfb/cart.html"')
                content = content.replace('href="/entrega"', f'href="{prefix}entrega/"')
                content = content.replace('window.location.href=\'/pagamento\'', f'window.location.href=\'{prefix}pagamento/\'')
                content = content.replace('window.location.href = \'/pagamento\'', f'window.location.href = \'{prefix}pagamento/\'')
                content = content.replace('window.location.href = `/payment/', f'window.location.href = `{prefix}payment/')
                content = content.replace('window.location.href = "/payment/', f'window.location.href = "{prefix}payment/')
                content = content.replace('window.location.href = `/entrega`', f'window.location.href = `{prefix}entrega/`')
                content = content.replace('window.location.href = "/entrega"', f'window.location.href = "{prefix}entrega/"')
                content = content.replace('window.location.href = `/obrigado`', f'window.location.href = `{prefix}obrigado/`')
                content = content.replace('window.location.href = "/obrigado"', f'window.location.href = "{prefix}obrigado/"')
                
                # Fix the back link in terms.html footer (it had href="terms.html", let's make it local terms.html)
                content = content.replace('href="terms.html"', f'href="{prefix}shop/681aaff4852ac923b1bcabfb/terms.html"')

                # Let's save back the file
                with open(file_path, 'w', encoding='utf-8') as f:
                    f.write(content)

if __name__ == "__main__":
    copy_js_fallbacks()
    fix_html_paths()
    print("Fix script completed successfully!")
