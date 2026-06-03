<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/public/css/style.css">
    <link rel="stylesheet" href="/public/css/navbar.css">
    <script src="https://kit.fontawesome.com/86fd901865.js" crossorigin="anonymous"></script>
    <title>Home</title>
</head>
<?php include __DIR__ . '/../includes/navbar.php'; ?>
<body>
    <div class="profileSection">
        <h1>Hallo! Mijn naam is <span class="highlight">Julian</span>.</h1>
        <img src="/public/images/profile.jpg" alt="Profile Picture"></img>
    </div>

   <div class="shortAbout"> 
        <h1>Software Developer</h1>

        <p>Ik ben een 18 jaar oude software developer, momenteel aan het studeren bij ROC midden Nederland in amersfoort. Ik zit nu in mijn 2e jaar van de opleiding.</p>
    </div>
    
    <div class="experience">
        <h1>Ervaring</h1>

        <p>Momenteel heb ik ervaring opgedaan in de volgende velden:</p>

        <div class="experienceContainer">
            <div class="experienceCard">
                <h2>Php <i class="fab fa-php"></i></h2>
                <p>Ik heb ervaring met database management en ben vertrouwd met het gebruik van SQL en MySQL.</p>
            </div>
            <div class="experienceCard">
                <h2>Python <i class="fab fa-python"></i></h2>
                <p>Ik heb ervaring met Python en ben vertrouwd met de taal en de verschillende libraries.</p>
            </div>
            <div class="experienceCard">
                <h2>JavaScript <i class="fab fa-js"></i></h2>
                <p>Ik ben ervaren met JavaScript en de meerdere types, waaronder ook NodeJS. Momenteel ben ik aan het oefenen met ReactJS.</p>
            </div>
            <div class="experienceCard">
                <h2>HTML & CSS <i class="fab fa-html5"></i> <i class="fab fa-css3-alt"></i></h2>
                <p>Ik heb ervaring met standaard styling en layout technieken binnen HTML en CSS.</p>
            </div>
        </div>
    </div>
</body>
</html>