<?php include('partials_front/menu.php'); ?>

<?php
if(isset($_POST['submit']))
{
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $subject = mysqli_real_escape_string($conn,$_POST['subject']);
    $message = mysqli_real_escape_string($conn,$_POST['message']);

    $sql = "INSERT INTO contact_messages(name,email,subject,message)
            VALUES('$name','$email','$subject','$message')";

    if(mysqli_query($conn,$sql))
    {
        echo "<script>alert('Message Sent Successfully!');</script>";
    }
    else
    {
        echo "<script>alert('Error Sending Message!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Us - Food Order System</title>

    <style>

        body{
            font-family:'Segoe UI',sans-serif;
            margin:0;
            padding:0;
            background:linear-gradient(135deg,#ffecd2,#fcb69f);
        }

        .contact-section{
            padding:50px 0;
        }

        .contact-container{
            width:80%;
            max-width:900px;
            margin:auto;
            background:#fff;
            padding:40px;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.15);
        }

        .contact-title{
            text-align:center;
            color:#ff6b00;
            font-size:40px;
            margin-bottom:30px;
        }

        .contact-title:after{
            content:'';
            display:block;
            width:80px;
            height:4px;
            background:#ff6b00;
            margin:10px auto;
            border-radius:10px;
        }

        .input-box{
            width:100%;
            padding:15px;
            margin:12px 0;
            border:1px solid #ddd;
            border-radius:10px;
            font-size:16px;
            box-sizing:border-box;
            transition:0.3s;
        }

        .input-box:focus{
            border-color:#ff6b00;
            outline:none;
            box-shadow:0 0 10px rgba(255,107,0,0.3);
        }

        textarea{
            height:150px;
            resize:none;
        }

        .btn-send{
            width:100%;
            padding:15px;
            background:linear-gradient(45deg,#ff6b00,#ff914d);
            color:white;
            border:none;
            border-radius:10px;
            font-size:18px;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;
        }

        .btn-send:hover{
            transform:translateY(-3px);
            box-shadow:0 8px 20px rgba(255,107,0,0.4);
        }

        .contact-info{
            margin-top:30px;
            text-align:center;
            border-top:1px solid #eee;
            padding-top:20px;
        }

        .contact-info h3{
            color:#333;
            margin-bottom:15px;
        }

        .contact-info p{
            margin:8px 0;
            color:#666;
            font-size:16px;
        }

        @media(max-width:768px)
        {
            .contact-container{
                width:95%;
                padding:20px;
            }

            .contact-title{
                font-size:30px;
            }
        }

    </style>
</head>

<body>

<section class="contact-section">

    <div class="contact-container">

        <h2 class="contact-title">📞 Contact Us</h2>

        <form method="POST">

            <input type="text"
                   name="name"
                   class="input-box"
                   placeholder="👤 Enter Your Name"
                   required>

            <input type="email"
                   name="email"
                   class="input-box"
                   placeholder="📧 Enter Your Email"
                   required>

            <input type="text"
                   name="subject"
                   class="input-box"
                   placeholder="📝 Enter Subject"
                   required>

            <textarea name="message"
                      class="input-box"
                      placeholder="💬 Write Your Message"
                      required></textarea>

            <button type="submit"
                    name="submit"
                    class="btn-send">
                🚀 Send Message
            </button>

        </form>

        <div class="contact-info">

            <h3>🍽️ Food Order System</h3>

            <p>📧 wow@foodorder.com</p>

            <p>📱 +91 9158615084</p>

            <p>📍 Sangli, Maharashtra, India</p>

        </div>

    </div>

</section>

</body>
</html>

<?php include('partials_front/footer.php'); ?>