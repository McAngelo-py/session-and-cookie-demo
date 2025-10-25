<?php
session_start();
// --- Handle form submissions ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Save username and favorite color
    if (isset($_POST['save'])) {
        $_SESSION['username'] = $_POST['username'];
        setcookie('favorite_color', $_POST['favorite_color'], time() + 3600, "/");
    }
    // Delete favorite color cookie
    if (isset($_POST['delete_cookie'])) {
        setcookie('favorite_color', '', time() - 3600, "/"); // Expire cookie
    }
    // Redirect to avoid resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>
<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@600;700&display=swap" rel="stylesheet">
<title>Session & Cookie Demo</title>
<style>
* {
    box-sizing: border-box;
    font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
}
body {
    background: linear-gradient(135deg, #000000ff, #202020ff);
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100vh;
    margin: 0;
}
.container {
    background: rgba(255,255,255,0.92);
    backdrop-filter: saturate(180%) blur(12px);
    padding: 35px;
    border-radius: 16px;
    width: 420px;
    box-shadow: 0 12px 35px rgba(0,0,0,0.25);
    border: 1px solid rgba(255,255,255,0.35);
    text-align: center;
    transition: transform 0.3s ease;
}
.container:hover {
    transform: translateY(-5px);
}
h2 {
    color: #222;
    margin-bottom: 20px;
    font-family: "Sora", sans-serif;
    letter-spacing: 0.2px;
}
label {
    display: block;
    text-align: left;
    font-weight: 600;
    margin: 10px 0 5px;
    color: #444;
}
input[type="text"], input[type="color"] {
    width: 100%;
    height: 42px;
    font-weight: bolder;
    padding: 10px 12px;
    margin-bottom: 16px;
    border: 1.5px solid #dcdcdc;
    border-radius: 12px;
    background: rgba(255,255,255,0.95);
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.1s ease;
}
input[type="text"]:focus, input[type="color"]:focus {
    border-color: var(--fav-base);
    outline: none;
    box-shadow: 0 0 0 3px rgba(0,0,0,0.06), 0 8px 16px rgba(0,0,0,0.08);
}

/* Improved native color input look */
input[type="color"] {
    appearance: none;
    padding: 0;
}
input[type="color"]::-webkit-color-swatch-wrapper {
    padding: 0;
    border-radius: 10px;
}
input[type="color"]::-webkit-color-swatch {
    border: none;
    border-radius: 10px;
}

.btn {
    width: 100%;
    padding: 10px;
    margin-top: 10px;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease;
}
.btn-save {
    background-color: #4f8df3;
    color: white;
}
.btn-save:hover {
    background-color: #3a73d9;
    transform: scale(1.03);
}
.btn-delete {
    background-color: #dc3545;
    color: white;
}
.btn-delete:hover {
    background-color: #b02a37;
    transform: scale(1.03);
}
.info {
    margin-top: 24px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}
.tile {
    position: relative;
    background: rgba(255,255,255,0.92);
    border: 1px solid rgba(0,0,0,0.06);
    border-radius: 14px;
    padding: 16px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
}
.tile::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 5px;
    border-radius: 14px 0 0 14px;
    background: linear-gradient(180deg, var(--fav-light), var(--fav-dark));
}
.tile-header {
    font-size: 12px;
    font-weight: 600;
    color: #666;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.tile-value {
    margin-top: 6px;
    font-size: 16px;
    font-weight: 600;
    color: #222;
    display: flex;
    align-items: center;
}
.swatch-xl {
    display: inline-block;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    border: 1px solid #ccc;
    margin-left: 10px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.12);
}
</style>
<?php
  $favorite = (isset($_COOKIE['favorite_color']) && preg_match('/^#[0-9A-Fa-f]{6}$/', $_COOKIE['favorite_color']))
    ? $_COOKIE['favorite_color']
    : '#4f8df3';
  function hexToRgb($hex) {
    $hex = ltrim($hex, '#');
    return [hexdec(substr($hex,0,2)), hexdec(substr($hex,2,2)), hexdec(substr($hex,4,2))];
  }
  function rgbToHex($r,$g,$b) {
    return sprintf('#%02x%02x%02x', max(0,min(255,$r)), max(0,min(255,$g)), max(0,min(255,$b)));
  }
  function lighten($hex, $amount) {
    [$r,$g,$b] = hexToRgb($hex);
    $r = (int) round($r + (255 - $r) * $amount);
    $g = (int) round($g + (255 - $g) * $amount);
    $b = (int) round($b + (255 - $b) * $amount);
    return rgbToHex($r,$g,$b);
  }
  function darken($hex, $amount) {
    [$r,$g,$b] = hexToRgb($hex);
    $r = (int) round($r * (1 - $amount));
    $g = (int) round($g * (1 - $amount));
    $b = (int) round($b * (1 - $amount));
    return rgbToHex($r,$g,$b);
  }
  $light = lighten($favorite, 0.35);
  $dark  = darken($favorite, 0.35);
?>
<style>
  :root {
    --fav-base: <?php echo $favorite; ?>;
    --fav-light: <?php echo $light; ?>;
    --fav-dark: <?php echo $dark; ?>;
  }
  .gradient-1 { background: var(--fav-light) !important; }
  .gradient-2 { background: var(--fav-dark) !important; }
  .gradient-3 { background: var(--fav-base) !important; }

  input[type="text"]:focus, input[type="color"]:focus { border-color: var(--fav-base) !important; }
  .btn-save { background-color: var(--fav-base) !important; }
  .btn-save:hover { background-color: var(--fav-dark) !important; }
</style>
</head>
<body>
<div class="wrapper">
  <div class="gradient gradient-1"></div>
  <div class="gradient gradient-2"></div>
  <div class="gradient gradient-3"></div>
</div>
<div class="container">
    <h2>Session & Cookie Demo</h2>
    <form method="post" action="">
        <label>Username</label>
        <input type="text" name="username" placeholder="Enter your name" required>

        <label>Favorite Color</label>
        <input type="color" id="favColorInput" name="favorite_color" required value="<?php echo isset($_COOKIE['favorite_color']) ? htmlspecialchars($_COOKIE['favorite_color']) : '#4f8df3'; ?>">
        <input type="submit" name="save" value="Save Info" class="btn btn-save">
    </form>
    <form method="post" action="">
        <input type="submit" name="delete_cookie" value="Delete Favorite Color" class="btn btn-delete">
    </form>
    <div class="info">
      <div class="tile">
        <div class="tile-header">Username</div>
        <div class="tile-value">
          <?php if (isset($_SESSION['username'])) { echo htmlspecialchars($_SESSION['username']); } else { echo "Not set yet"; } ?>
        </div>
      </div>
      <div class="tile">
        <div class="tile-header">Favorite Color</div>
        <div class="tile-value">
          <?php if (isset($_COOKIE['favorite_color'])) { $color = htmlspecialchars($_COOKIE['favorite_color']); echo $color; } else { echo "Not set yet"; } ?>
          <?php if (isset($_COOKIE['favorite_color'])) { ?>
            <span class="swatch-xl" style="background: <?php echo $color; ?>;"></span>
          <?php } ?>
        </div>
      </div>
    </div>
</div>
<script>
  function hexToRgb(hex){hex=hex.replace('#','');return {r:parseInt(hex.substring(0,2),16),g:parseInt(hex.substring(2,4),16),b:parseInt(hex.substring(4,6),16)};}
  function rgbToHex(r,g,b){const toHex=v=>v.toString(16).padStart(2,'0');return `#${toHex(r)}${toHex(g)}${toHex(b)}`;}
  function lighten(hex, amount){const {r,g,b}=hexToRgb(hex);const nr=Math.round(r+(255-r)*amount);const ng=Math.round(g+(255-g)*amount);const nb=Math.round(b+(255-b)*amount);return rgbToHex(nr,ng,nb);}
  function darken(hex, amount){const {r,g,b}=hexToRgb(hex);const nr=Math.round(r*(1-amount));const ng=Math.round(g*(1-amount));const nb=Math.round(b*(1-amount));return rgbToHex(nr,ng,nb);}
  function applyColor(hex){const root=document.documentElement.style;root.setProperty('--fav-base',hex);root.setProperty('--fav-light',lighten(hex,0.35));root.setProperty('--fav-dark',darken(hex,0.35));}
  document.addEventListener('DOMContentLoaded',function(){const el=document.getElementById('favColorInput');if(!el) return;applyColor(el.value);el.addEventListener('input',function(e){applyColor(e.target.value);});});
</script>
</body>
</html>