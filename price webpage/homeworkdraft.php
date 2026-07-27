<?php 
// Database connection settings 
$host = "srv02958.soton.ac.uk"; 
$username = "MANG6531_student"; 
$password = "tintin6531"; 
$database = "mgmt_webapp_msc"; 
// Create a new mysqli connection 
$mysqli = new mysqli($host, $username, $password, $database); 
// Check for connection errors 
if ($mysqli->connect_error) { 
die("Connection failed: " . $mysqli->connect_error); 
} 

//Prepare SQL query to fetch product information
$packages = [];
$addons = [];
$discounts = [];

$result = $mysqli->query("SELECT package_id, name, speed_mbps, price FROM packages");
while ($row = $result->fetch_assoc()) { $packages[] = $row; }

$result = $mysqli->query("SELECT addon_id, name, price FROM addons");
while ($row = $result->fetch_assoc()) { $addons[] = $row; }

$result = $mysqli->query("SELECT id, name, rate FROM discounts");
while ($row = $result->fetch_assoc()) { $discounts[] = $row; }
?>



<!DOCTYPE html>
<html lang="en">
<head> 
<title>ClearNet Broadband</title> 
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

     <!--Bootstrap CSS: used for responsive layout -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
     <!--my CSS-->
<link rel="stylesheet" href="/~bt3n25/style.css">

<!--google font setting-->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Abril+Fatface&family=DM+Serif+Display:ital@0;1&family=Fascinate+Inline&family=Google+Sans+Flex:opsz,wght@6..144,1..1000&family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&family=Jersey+10&family=Noto+Serif:ital,wght@0,100..900;1,100..900&family=Titan+One&display=swap" rel="stylesheet">
</head>

<!---->
<!--body begins with disclaimer-->
<body> 
  <p class="jersey-10-small">(Note that this is a fictitious website that was developed by a student as part of a programming assignment. None of the content on this page is meant to be genuine nor should it be taken as such.)</p>
<!--report button-->
<p><input id="reportBtn" type="button" value="Show Report" class="button-grey" onclick="toggleReport()">
</p>
<div id="mainContent">

  
<!--AAAAAAAAAall main content start-->






<!--logo and mission-->
<header class="container py-4" style="width: 100%; padding: 0;">
    <div class="d-flex flex-column flex-md-row align-items-center gap-3" style="margin: 0; padding: 0;">
    <img src="/~bt3n25/logo.png" alt="ClearNet logo" class="logo-img" style="width: 400px; height: auto; margin-left: -50px;">

    <div>
      <h1 class="fascinate-inline-regular"> ClearNet <h1>
    <h1 class="display-4 fw-bold text-center darktopic"> Faster, Simpler, Clearer.</h1>
    <p class="lead text-center jersey-10">Get your fast, reliable broadband packages in one place.</p>
    </div>
  </div>
  </header>



<!--three packages-->
<div class="container my-5">
  <h2 class="titan-one-regular mb-4">Packages_</h2>


<!--three table style-->
<div class="container my-4">
  <div class="row justify-content-center g-4">


<?php foreach ($packages as $row) { ?>
  <div class="col-md-4">
    <table class="table text-center shadow">
      <tr class="table-dark">
        <th colspan="2"><?php echo htmlspecialchars($row['name']); ?></th>
      </tr>
      <tr>
        <td class="fw-bold" style="color:#00aaaa;">Speed</td>
        <td><?php echo htmlspecialchars($row['speed_mbps']); ?> Mbps</td>
      </tr>
      <tr>
        <td class="fw-bold" style="color:#00aaaa;">Price</td>
        <td>£<?php echo htmlspecialchars($row['price']); ?> / month</td>
      </tr>
     <tr>
        <td colspan="2">
        <input type="radio" name="selected_package"
           value="<?php echo htmlspecialchars($row['name']); ?>"
           data-price="<?php echo htmlspecialchars($row['price']); ?>"
           onclick="updateQuote()"> Select
        </td>
        </tr>

    </table>
  </div>
<?php } ?>

  </div>
</div>


<!--quote calculator: new table-->
<div class="container my-5">
  <h2 class="titan-one-regular mb-4">Quote Calculator_</h2>

  <table class="table text-center shadow">
    <tr class="table-dark">
      <th colspan="2">Cost breakdown</th>
    </tr>
    <tr>
      <td class="fw-bold" style="color:#00aaaa;">Package</td>
      <td id="quotePackage">Please select</td>
    </tr>
    <tr>
      <td class="fw-bold" style="color:#00aaaa;">Base price</td>
      <td id="quotePrice">£0.00</td>
    </tr>
    <tr>
  <td class="fw-bold" style="color:#00aaaa;">Discount</td>
  <td>
    <input type="radio" name="discount" value="0" checked onclick="updateQuote()"> None
    <input type="radio" name="discount" value="0.20" onclick="updateQuote()"> Student 20%
    <input type="radio" name="discount" value="0.25" onclick="updateQuote()"> NHS staff 25%
  </td>
</tr>
<tr>
  <td class="fw-bold" style="color:#00aaaa;">Discount amount</td>
  <td id="quoteDiscount">£0.00</td>
</tr>
<tr>
  <td class="fw-bold" style="color:#00aaaa;">Optional add-ons</td>
  <td>
    <?php foreach ($addons as $addon) { ?>
      <input type="checkbox" class="addon-option"
             data-price="<?php echo htmlspecialchars($addon['price']); ?>"
             onclick="updateQuote()">
      <?php echo htmlspecialchars($addon['name']); ?>
      (£<?php echo htmlspecialchars($addon['price']); ?>)
      <br>
    <?php } ?>
  </td>
</tr>
<tr>
  <td class="fw-bold" style="color:#00aaaa;">Add-on costs</td>
  <td id="quoteAddons">£0.00</td>
</tr>
<tr>
  <td class="fw-bold" style="color:#00aaaa;">15% VAT amount</td>
  <td id="quoteVAT">£0.00</td>
</tr>
<tr class="table-dark">
  <td class="fw-bold">Final total</td>
  <td id="quoteTotal" class="fw-bold">£0.00</td>
</tr>

  </table>
</div>

    <!--Contact form: new table-->
<div class="container my-5">
  <h2 class="titan-one-regular mb-4">Contact_</h2>

  <form onsubmit="showContactMessage(); return false;">
    <table class="table text-center shadow">
            <tr class="table-dark">
        <th colspan="2">Contact form</th>
      </tr>
       <tr>
        <td class="fw-bold" style="color:#00aaaa;">Name</td>
        <td><input type="text" class="form-control" required></td>
      </tr>
      <tr>
        <td class="fw-bold" style="color:#00aaaa;">Email</td>
        <td><input type="email" class="form-control" required></td>
      </tr>
      <tr>
        <td class="fw-bold" style="color:#00aaaa;">Message<br><br><small> (Max 500 characters) </small> </td>
        <td><textarea class="form-control" rows="3" maxlength="500" required></textarea></td>
      </tr>
      <tr>
        <td colspan="2">
          <button type="submit" class="main-action-btn">Submit</button>
        </td>
      </tr>
    </table>
  </form>
  <p id="contactMessage" class="google-sans text-center"></p>
</div>

<!--alert window-->
<div class="modal fade" id="thankModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow">
      <div class="modal-header bg-dark">
        <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <h2 class="fascinate-inline-regular thank-text">Thank you</h2>
      </div>
    </div>
  </div>
</div>



<h1 class="google-sans">Clear connections. Smarter living.</h1>

<!--AAAAAAAAAAAAAAAall main content closing-->


<!--report button function: learn if, inframe and other functions-->
</div>
<div id="reportArea" style="display: none;">
  <iframe id="reportBox" style="width: 100%; height: 100%; border: none;"></iframe>
</div>
<script>
function toggleReport() {
  var main = document.getElementById("mainContent");
  var area = document.getElementById("reportArea");
  var box = document.getElementById("reportBox");
  var btn = document.getElementById("reportBtn");

  if (area.style.display === "none") {
    main.style.width = "67vw";

    area.style.display = "block";
    area.style.position = "fixed";
    area.style.top = "0";
    area.style.right = "0";
    area.style.width = "33vw";
    area.style.height = "100vh";
    area.style.backgroundColor = "white"
    area.style.borderLeft = "1px solid #ccc";
    area.style.boxSizing = "border-box";

    box.src = "/~bt3n25/report.html";
    btn.value = "Hide Report";
  } else {
    main.style.width = "100%";

    area.style.display = "none";
    box.src = "";
    btn.value = "Show Report";
  }
}
</script>


<!--select and calculator function-->
<script>
function updateQuote() {
  var selectedPackage = document.querySelector('input[name="selected_package"]:checked');
  var selectedDiscount = document.querySelector('input[name="discount"]:checked');

  if (!selectedPackage) { return; }

  var basePrice = Number(selectedPackage.dataset.price);
  var discountRate = Number(selectedDiscount.value);
  var discountAmount = basePrice * discountRate;

  var addonBoxes = document.querySelectorAll(".addon-option:checked");
  var addonTotal = 0;

  for (var i = 0; i < addonBoxes.length; i++) {
    addonTotal = addonTotal + Number(addonBoxes[i].dataset.price);
  }

  var subtotal = basePrice + addonTotal - discountAmount;
  var vatAmount = subtotal * 0.15;
  var finalTotal = subtotal + vatAmount;

  document.getElementById("quotePackage").innerHTML = selectedPackage.value;
  document.getElementById("quotePrice").innerHTML = "£" + basePrice.toFixed(2);
  document.getElementById("quoteDiscount").innerHTML = "-£" + discountAmount.toFixed(2);
  document.getElementById("quoteAddons").innerHTML = "£" + addonTotal.toFixed(2);
  document.getElementById("quoteVAT").innerHTML = "£" + vatAmount.toFixed(2);
  document.getElementById("quoteTotal").innerHTML = "£" + finalTotal.toFixed(2);
}
//Contact form function
function showContactMessage() {
  var thankModal = new bootstrap.Modal(document.getElementById("thankModal"));
  thankModal.show();
}

</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>


</body> 
</html>