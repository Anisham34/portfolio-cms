<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>contactmepage</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
     <header class="navbar">
        <div class="navbar-container">
            <div class="logo" onclick="window.location.href='home.php'">cn</div>
        </div>
        <nav class="nav-links">
            <a href="home.php">Home</a>
            <a href="about.php">About Me</a>
            <a href="myworks.php">My Works</a>
            <a href="contact.php">Contacts</a>
        </nav>
        
        <button id="resume" onclick="openDriveFile()">Resume</button>
    </header>
    <section class="contact-section">
        <div class="contact-header">
            <h2><span class="part1">Contact</span><span class="part2">Me</span></h2>
            <p>Have a project in mind or just want to connect? Whether it’s a full-time role, 
                freelance project, or creative collaboration — I’m open to new opportunities and conversations.</p>
        </div>
        <div class="contact-body">
            <div class="contact-form-left">
                <h3><span class="part1">Contact</span><span class="part2">Form</span></h3>
                <form class="contact-form" id="ContactForm" >
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" placeholder="Enter Full Name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="example@gmail.com" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone no.</label>
                        <input type="number" id="phone" name="phone" placeholder="Enter Your Phone Number" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea name="message" id="message" placeholder="Enter Your Message Here!!!" rows="6" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="select">Project Type</label>
                        <select name="project-type" id="ProjectType">
                            <option value="fulltime">Full Time</Time></option>
                            <option value="parttime">Part Time</option>
                            <option value="freelance">Freelance</option>
                        </select>
                    </div>
                    <button type="submit" class="submit-btn">Submit</button>
                </form>
            </div>
            <div class="contact-form-right">
                <h3><span class="part1">Contact</span><span class="part2">Info</span></h3>
                <h4><i class="fas fa-envelope"></i>lamichhaneanisham@gmail.com</h4>
                <h4><i class="fas fa-phone"></i>+977 9864483254</h4>
            </div>
        </div>

        
    </section>

    <section class="footer">
        <div class="footer-container">
            <div class="quicklinks">
                <h4><span class="part1">Quick</span><span class="part2"> Links</span></h4>
                <ul>
                    <li><a href="home.php">Home</a></li>
                    <li><a href="about.php">About Me</a></li>
                    <li><a href="myworks.php">My Works</a></li>
                    <li><a href="reviews.php">Reviews</a></li>
                    <li><a href="contact.php">Contact Me</a></li>
                </ul>
            </div>
            <div class="socials">
                <h4><span class="part1">My</span><span class="part2"> Socials</span></h4>
                <ul>
                    <li><a href="https://www.linkedin.com/in/anisham-lamichhane-2b3639326/" target="_blank">LinkedIn</a></li>
                    <li><a href="#">Github</a></li>
                </ul>
            </div>
            
             <div class="footer-contacts">
                <h4><span class="part1">My</span><span class="part2"> Contacts</span></h4>
                <ul>
                    <li><address>Phone: +977 9864483254</address></li>
                    <li><address>Email: lamichhaneanisham@gmail.com</address></li>
                    <li><address>Syuchatar-5,Kathmandu</address></li>
                </ul>
            </div>
            <div class="footer-logo" onclick="window.location.href='home.php'">cn</div>
        </div>
    </section>

    <section class="copyright-section">
        <div class="copyright-container">
            <p>© 2025 Anisham Lamichhane. All rights reserved.</p>
        </div>
    </section>

    <script src="script.js"></script>
</body>
</html>
