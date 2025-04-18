<x-user-header />

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Speak Up & Ask Away </title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 700px;
            margin: 40px auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #222;
            margin-bottom: 10px;
        }

        p{
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            margin-top: 20px;
            font-weight: bold;
        }

        textarea,
        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #aaa;
            border-radius: 6px;
        }

        button {
            margin-top: 30px;
            background-color: #A9A9A9;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }

        button:hover {
            background-color: #696969;
        }

        .social-section {
            text-align: center;
            margin-top: 20px;
        }

        .social-section a {
            margin: 0 10px;
            text-decoration: none;
            color: #333;
            font-size: 24px;
            transition: color 0.3s;
        }

        .social-section a:hover {
            color: #A9A9A9;
        }

        .rating-section {
            display: flex;
            flex-direction: row-reverse;
            justify-content: start;
            gap: 5px;
            margin-top: .20px;
        }


        .rating-section input[type="radio"] {
            display: none;
        }

        .rating-section label {
            font-size: 30px;
            color: #ccc;
            cursor: pointer;
            transition: color 0.2s, transform 0.2s;
        }

        .rating-section label:hover,
        .rating-section label:hover~label {
            color:#555555;
            transform: scale(1.1);
        }

        .rating-section input[type="radio"]:checked~label {
            color:#555555;
        }

        .satisfaction-section {
            display: flex;
            justify-content: space-around;
            align-items: center;
            margin-top: 10px;
        }

        .satisfaction input[type="radio"] {
            display: none;
        }

        .satisfaction span {
            font-size: 30px;
            background-color: #eee;
            padding: 12px;
            border-radius: 50%;
            transition: transform 0.2s, background-color 0.2s;
            cursor: pointer;
            display: inline-block;
        }

        .satisfaction input[type="radio"]:checked+span {
            background-color: #A9A9A9;
            transform: scale(1.3);
            color: white;
        }
    </style>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>

<body>
    <div class="container">
        <h1>Speak Up & Ask Away</h1>
        <p>Any feedback you provide will be kept anonymous.</p>
        @if(session('success'))
            <div
                style="background-color: #d4edda; color: #155724; padding: 12px 20px; border: 1px solid #c3e6cb; border-radius: 6px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif
        <form action="{{ route('contact.submit') }}" method="POST">
            @csrf
            <label for="testimonial">Your Testimonial:</label>
            <textarea name="testimonial" id="testimonial" rows="4" required></textarea>
            <label for="problem">Your Problem:</label>
            <textarea name="problem" id="problem" rows="4" required></textarea>

            <label><strong>What is your satisfaction level?</strong></label>
            <p style="color:gray;">Does out services solve your problem?</p>
            <div class="satisfaction-section">
                <label class="satisfaction">
                    <input type="radio" name="satisfaction" value="1" required>
                    <span style="font-size: 1.1em;">Very Dissatisfied</span>
                </label>
                <label class="satisfaction">
                    <input type="radio" name="satisfaction" value="2" required>
                    <span style="font-size: 1.1em;">Dissatisfied</span>
                </label>
                <label class="satisfaction">
                    <input type="radio" name="satisfaction" value="3" required>
                    <span style="font-size: 1.1em;">Neutral</span>
                </label>
                <label class="satisfaction">
                    <input type="radio" name="satisfaction" value="4" required>
                    <span style="font-size: 1.1em;">Satisfied</span>
                </label>
                <label class="satisfaction">
                    <input type="radio" name="satisfaction" value="5" required>
                    <span style="font-size: 1.1em;">Very Satisfied</span>
                </label>
            </div>

            <label><strong>Overall Rating</strong></label>
            <div class="rating-section">
                <input type="radio" id="star5" name="rating" value="5" required>
                <label for="star5" title="5 stars">★</label>
                <input type="radio" id="star4" name="rating" value="4" required>
                <label for="star4" title="4 stars">★</label>
                <input type="radio" id="star3" name="rating" value="3" required>
                <label for="star3" title="3 stars">★</label>
                <input type="radio" id="star2" name="rating" value="2" required>
                <label for="star2" title="2 stars">★</label>
                <input type="radio" id="star1" name="rating" value="1" required>
                <label for="star1" title="1 star">★</label>
            </div>
            <button type="submit">Submit Feedback</button>

            <div class="social-section">
                <a href="https://facebook.com/yourbooktrip" target="_blank"><i class="fab fa-facebook"></i></a>
                <a href="https://instagram.com/yourbooktrip" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="https://twitter.com/yourbooktrip" target="_blank"><i class="fab fa-twitter"></i></a>

            </div>
        </form>
    </div>
</body>
</html>