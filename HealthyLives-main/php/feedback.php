<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback</title>
    <link rel="icon" type="image/x-icon" href="images/logo2.png">

    <script src="../js/tele_fb_script.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    

    <link rel="stylesheet" href="../styles/feedback.css">

</head>
<body>
    <?php include 'header.php'; ?>
	
    <br><br><br><br><br>
	
	<main>
    <section>
    <div class="container" style="color:white;">
        <h1 style="color:white;">Feedback Form</h1>
        <form action="submit_feedback.php" method="POST">
            <label for="name">Your Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Your Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="message">Your Feedback:</label>
            <textarea id="message" name="message" required></textarea>

            <div class="rating">
                <input type="radio" id="star5" name="rating" value="5" required>
                <label for="star5">*</label>
                <input type="radio" id="star4" name="rating" value="4">
                <label for="star4">*</label>
                <input type="radio" id="star3" name="rating" value="3">
                <label for="star3">*</label>
                <input type="radio" id="star2" name="rating" value="2">
                <label for="star2">*</label>
                <input type="radio" id="star1" name="rating" value="1">
                <label for="star1">*</label>
            </div>

            <input type="submit" value="Submit Feedback">
        </form>
    </div>
    
	</section>
	</main>
    
    <?php include 'footer.php'; ?>
</body>
</html>
