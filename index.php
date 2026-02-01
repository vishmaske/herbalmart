<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<title>Amazing Online Herbal Care</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<!-- Custom CSS -->
<link rel="stylesheet" href="style.css">

<style>

/* HERO SECTION */
.hero {
background: linear-gradient(to right, #198754, #0d6efd);
color:white;
padding:70px 20px;
text-align:center;
border-radius:10px;
}

/* CATEGORY BOX */
.category-box {
background:white;
border-radius:10px;
padding:20px;
box-shadow:0px 4px 10px rgba(0,0,0,0.1);
transition:0.3s;
}

.category-box:hover {
transform:translateY(-5px);
}

/* TRUST ICONS */
.trust-box {
text-align:center;
padding:20px;
}

.trust-box i {
font-size:40px;
color:#198754;
margin-bottom:10px;
}

</style>

</head>

<body>

<!-- ================= NAVBAR ================= -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container">

<a class="navbar-brand" href="#">
<img src="Images/logo.png" width="55">
</a>

<span class="navbar-text text-white fw-bold">
Amazing Online Herbal Care
</span>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="navbarMenu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link active" href="#">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#products">Products</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#">About</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#">Contact</a>
</li>

<?php if(isset($_SESSION['user_id'])){ ?>

<li class="nav-item text-white mt-2 me-2">
Welcome <?php echo htmlspecialchars($_SESSION['user_name']); ?>
</li>

<li class="nav-item">
<a class="btn btn-danger" href="logout.php">Logout</a>
</li>

<?php } else { ?>

<li class="nav-item">
<a class="btn btn-success" href="login.php">Login</a>
</li>

<?php } ?>

</ul>

</div>
</div>
</nav>
<?php if(isset($_SESSION['user_id'])){ ?>

<li class="nav-item">
<a class="nav-link" href="my_orders.php">
<i class="fa fa-box"></i> My Orders
</a>
</li>

<?php } ?>

<!-- ================= HERO SECTION ================= -->

<div class="container mt-4">

<div class="hero">

<h1>100% Organic Herbal Products</h1>

<p class="lead">Pure | Natural | Chemical Free | Trusted By Thousands</p>

<a href="#products" class="btn btn-light btn-lg mt-2">
Shop Now
</a>

</div>

</div>

<!-- ================= CATEGORIES ================= -->

<div class="container mt-5">

<h3 class="text-center mb-4">Popular Categories</h3>

<div class="row text-center">

<div class="col-md-3 mb-3">
<div class="category-box">
<i class="fa-solid fa-leaf fa-2x text-success"></i>
<h6 class="mt-2">Herbal Powders</h6>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="category-box">
<i class="fa-solid fa-spa fa-2x text-success"></i>
<h6 class="mt-2">Ayurvedic Care</h6>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="category-box">
<i class="fa-solid fa-heart fa-2x text-success"></i>
<h6 class="mt-2">Immunity Boosters</h6>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="category-box">
<i class="fa-solid fa-seedling fa-2x text-success"></i>
<h6 class="mt-2">Organic Supplements</h6>
</div>
</div>

</div>
</div>

<!-- ================= PRODUCTS ================= -->

<div class="container mt-5" id="products">

<h3 class="text-center mb-4">Featured Products</h3>

<div class="row">

<?php

$query = "SELECT * FROM products WHERE status='Active'";
$result = mysqli_query($conn,$query);

while($row = mysqli_fetch_assoc($result)){

$image = isset($row['image']) ? trim($row['image']) : "";
$imgPath = "Images/".$image;

if($image=="" || !file_exists($imgPath)){
    $imgPath="Images/default.jpg";
}

?>

<div class="col-md-4 mb-4">

<div class="card h-100 shadow-sm">

<img src="<?php echo $imgPath; ?>" class="card-img-top">

<div class="card-body text-center">

<h5><?php echo htmlspecialchars($row['name']); ?></h5>

<h6 class="text-success">₹<?php echo $row['price']; ?></h6>

<a href="add_to_cart.php?id=<?php echo $row['id']; ?>"
class="btn btn-success mt-2">

<i class="fa fa-cart-plus"></i> Add To Cart

</a>

</a>

</div>

</div>

</div>

<?php } ?>

</div>
</div>

<!-- ================= TRUST SECTION ================= -->

<div class="container mt-5">

<div class="row">

<div class="col-md-3 trust-box">
<i class="fa-solid fa-truck-fast"></i>
<h6>Fast Delivery</h6>
</div>

<div class="col-md-3 trust-box">
<i class="fa-solid fa-certificate"></i>
<h6>100% Organic</h6>
</div>

<div class="col-md-3 trust-box">
<i class="fa-solid fa-shield"></i>
<h6>Secure Payment</h6>
</div>

<div class="col-md-3 trust-box">
<i class="fa-solid fa-headset"></i>
<h6>24x7 Support</h6>
</div>

</div>

</div>

<!-- ================= FOOTER ================= -->

<footer class="footer bg-dark text-white text-center p-3 mt-5">
© 2026 Amazing Online Herbal Care | All Rights Reserved
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function confirmLogin(){
alert("Please Login To Continue Purchase");
window.location="login.php";
return false;
}
</script>

</body>
</html>
