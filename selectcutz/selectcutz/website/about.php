<?php include 'db.php'; $site=get_settings($conn); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Owner | SELECT CUTZ</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
</head>

<body>

<?php include 'header.php'; ?>

<section class="owner-section">

    <div>
        <img src="<?php echo e($site['OwnerPhoto']); ?>" alt="SELECT CUTZ Owner">
    </div>

    <div>
        <h1 class="owner-title" style="color:#d6a832;">
    Meet Tshego
</h1>
<h2 class="owner-subtitle" style="color:#d6a832 !important;">
    Founder & Professional Barber
</h2>

<p class="owner-text">
Tshego is the founder of SELECT CUTZ, a modern barber and salon business dedicated to delivering professional grooming services and exceptional customer experiences. With a passion for style, precision, and customer satisfaction, he established SELECT CUTZ to provide clients with quality haircuts, beard grooming, and modern hairstyling services in a welcoming environment.
</p>


<div class="mission-box">
    <h3 style="color:#d6a832 !important;">
    Our Mission
</h3>
    <p>
        To provide high-quality grooming services while delivering excellent customer service, convenience, and professionalism through innovative digital solutions.
    </p>
</div>

<div class="vision-box">
   <h3 style="color:#d6a832 !important;">
    Our Vision
</h3>
    <p>
        To become a leading barber and salon brand known for quality service, customer satisfaction, and modern grooming experiences.
    </p>
</div>

<a href="services.php" class="btn">Explore Our Services</a>

</div>

</section>

<?php include 'footer.php'; ?>

</body>
</html>