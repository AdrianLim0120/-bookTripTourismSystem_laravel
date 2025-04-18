<x-user-header/>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us - BookTrip.com</title>
    <style>
        body{
            font-family: Arial,sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        .container{
            max-width: 1200px;
            margin:auto;
            padding: 40px 20px;
        }

        .section{
            display:flex;
            flex-wrap:wrap;
            justify-content:center;
            align-items: center;
            gap:30px;
            margin-bottom:60px;
        }

        .section h2{
            font-size:28px;
            font-weight:bold;
            margin-bottom:15px;
        }

        .section p{
            font-size:16px;
            line-height:1.6;
        }

        .section img{
            width:100%;
            max-width:500px;
            border-radius:12px;
            box-shadow:0 4px 8px rgba(0,0,0,0.1);
        }

        .text-box{
            flex:1;
            min-width:300px;
            max-width:500px;
        }

        .steps{
            display:flex;
            flex-wrap:wrap;
            justify-content: center;
            gap:40px;
        }

        .step {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 250px;
            text-align: center;
        }

        .step i {
            font-size: 36px;
            color: #0d6efd;
            margin-bottom: 10px;
        }

        .founder {
            text-align: center;
        }

        .founder img {
            width: 400px;
            border-radius: 50%;
            margin-top: 20px;

        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="container">

    <div class="section">
        <div class="text-box">
            <h2>Why Choose BookTrip?</h2>
            <p>At BookTrip, we believe that travel should be accessible to everyone. Our mission is to provide you with the best travel deals and experiences, making your journey unforgettable.</p>
            <p>We are committed to offering a user-friendly platform that allows you to book activities with ease. Our team of travel experts is dedicated to ensuring that you have the best possible experience from start to finish.</p>
        </div>
        <img src="{{ asset('images/booking.jpg') }}" alt="Image Description">
    </div>

    <div class="section" style="flex-direction:column;">
        <h2>How to Book</h2>
        <div class="steps">
            <div class="step">
                <i class="fas fa-search" style="color: #696969;"></i>
                <h3>Search</h3>
                <p>Find the perfect activity for your trip.</p>
            </div>
            <div class="step">
                <i class="fas fa-calendar-alt "style="color: #696969;"></i>
                <h3>Checking Date</h3>
                <p>Browse time that works for you.</p>
            </div>
            <div class="step">
                <i class="fas fa-credit-card  "style="color: #696969;"></i>
                <h3>Book & Pay</h3>
                <p>Complete your booking securely online.</p>
            </div>
            <div class="step">
                <i class="fas fa-thumbs-up " style="color: #696969;"></i>
                <h3>Enjoy</h3>
                <p>Experience the adventure of a lifetime!</p>
            </div>
        </div>
    </div>

    <div class="founder">
    <img src="{{ asset('images/founder.jpg') }}" alt="Image Founder">
        <h2>Meet the Founder</h2>
        <p>Meet our dedicated team of travel experts. With years of experience and a passion for travel, we are committed to providing you with the best possible experience.</p>
    </div>  

</div>
</body>
</html>