<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>aboutpage</title>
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

    <section class="reviews" style="margin-top: 54px; margin-bottom: 120px;">
        <div class="review-header">
            <h2><span class="part1">Reviews &</span><span class="part2"> Testimonials</span></h2>
            <p>Here’s what developers, teammates, and mentors have shared about working with me — from hackathons 
                to real-world design projects, their feedback reflects how I collaborate, communicate, 
                and bring ideas to life through UI/UX.</p>
        </div>
        <div class="review-cards">
            <div class="review-card-1">
                <div class="description-up">
                    <p>“Working with Anisham was incredibly efficient. 
                        His designs were thoughtful, clean, and always aligned with the development flow.”</p>
                </div>
                <div class="review-author">
                    <div class="author-img">
                        <img src="images/Laxmiprofile.png" alt="Laxmiprofile">
                    </div>
                    <div class="author-info">
                        <h4>Laxmi Jamuna Dhungel</h4>
                        <p>Web Designer / Developer</p>
                    </div>
                </div>
            </div>

            <div class="review-card-2">
                <div class="description-up">
                    <p>“His design work during Techspark 1.0 was a standout. 
                        In a short time, he created a smooth, modern UI that really impressed the judges.”</p>
                </div>
                <div class="review-author">
                    <div class="author-img">
                        <img src="images/Abashprofile.png" alt="Abashprofile">
                    </div>
                    <div class="author-info">
                        <h4>Abhash Limbu</h4>
                        <p>Hackathon Teammate / Full Stack Developer</p>
                    </div>
                </div>
            </div>

             <div class="review-card-3">
                <div class="description-up">
                    <p>“Anisham has a great eye for detail and user flow. 
                        He always balances usability and visual clarity , a solid designer to have on any team.”</p>
                </div>
                <div class="review-author">
                    <div class="author-img">
                        <img src="images/Shubrajprofile.png" alt="Shubrajprofile">
                    </div>
                    <div class="author-info">
                        <h4>Shubharaj Subedi</h4>
                        <p>Full Stack Developer</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="review-cards" style="margin-top: 20px;">
            <div class="review-card-1">
                <div class="description-up">
                    <p>"HIs contribution to our hackathon project was game-changing. 
                        The UI was polished and gave our team a real edge. Calm under pressure too."</p>
                </div>
                <div class="review-author">
                    <div class="author-img">
                        <img src="images/Pankajprofile.png" alt="Pankajprofile">
                    </div>
                    <div class="author-info">
                        <h4>Pankaj Kshetri</h4>
                        <p>Backend Developer</p>
                    </div>
                </div>
            </div>

            <div class="review-card-2">
                <div class="description-up">
                    <p>“A collaborative spirit who understands the big picture. 
                        His design work always aligned with our brand goals — polished, on-time, and user-focused.”</p>
                </div>
                <div class="review-author">
                    <div class="author-img">
                        <img src="images/Jaminprofile.png" alt="Jaminprofile">
                    </div>
                    <div class="author-info">
                        <h4>Jamin Tamang</h4>
                        <p>Full Stack Developer</p>
                    </div>
                </div>
            </div>

             <div class="review-card-3">
                <div class="description-up">
                    <p>“The designs were not only beautiful but also made development easier.
                        He considered edge cases and made sure the user journey made sense from all sides.”</p>
                </div>
                <div class="review-author">
                    <div class="author-img">
                        <img src="images/Uniqueprofile.png" alt="Uniqueprofile">
                    </div>
                    <div class="author-info">
                        <h4>Unique Prajapati</h4>
                        <p>Mern Stack Developer</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


     <section class="CTA">
        <div class="cta-img-left">
            <img src="images/Ctaimg.png" alt="ctaimg">
        </div>
        <div class="cta-info-right">
            <h2><span class="part1">Designing</span><span class="part2"> From Nepal</span>
                <span class="part1">— Collaborating</span><span class="part2"> Worldwide</span></h2>
            <p>I’m a UI/UX designer based in Nepal, crafting smooth, user-focused digital experiences. From apps to websites.
                 Whether you're a startup, developer, or fellow creative, I’m open to building something meaningful together.
                Currently open to full-time roles, part-time collaborations, and select freelance projects.</p>
            <div class="cta-buttons">
                <button class="primary-btn" onclick="window.location.href='myworks.php'">View My Works</button>
                <button class="secondary-btn" onclick="window.location.href='contact.php'">Contact Me</button>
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
