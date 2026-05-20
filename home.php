<?php
$json_file = 'content.json';
if (file_exists($json_file)) {
    $json_data = file_get_contents($json_file);
    $content = json_decode($json_data, true);
} else {
    $content = [
        "hero_title" => "Anisham Lamichhane",
        "hero_subtitle" => "UI UX Designer",
        "hero_description" => "I'm a UI/UX designer based in Nepal, focused on creating clean, intuitive digital experiences that make technology feel simple and human. 
        With a deep interest in user behavior and visual clarity, I design interfaces that are not just functional but enjoyable to use. 
        Alongside UI/UX, I also explore digital art as a creative geek, helping me bring a unique visual touch to every project I work on."
    ];
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>anisham_portfolio</title>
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

    <section class="herosection">
        <div class="info-content-left">
            <h3 class="typing-text"><?php echo $content['hero_subtitle']; ?></h3>
            <h1><?php echo $content['hero_title']; ?></h1>
            <p><?php echo $content['hero_description']; ?></p>
            <div class="button-container">
                <button onclick="window.location.href='myworks.php'">View My Works</button>
                <button onclick="window.location.href='contact.php'">Contact Me</button>
            </div>
            
        </div>

        <div class="profile-photo-right">
            <img src="images/profileimage.png" alt="Profile-photo">

        </div>

    </section>

    <section class="myskills">
        <div class="skill-header"> 
            <h2><span class="part1">My Skills &</span><span class="part2"> Tools</span></h2>
            <p>I design clean, user-focused interfaces using tools like Figma, Framer and Webflow. 
            From wireframes to final visuals, I focus on clarity, consistency, and thoughtful user experience</p>
        </div>
       
        <div class="skill-cards">
            <div class="card-1">
                <h3><span class="part1">Design</span><span class="part2">Tools</span></h3>
                <ul>
                    <li><i class="fas fa-check"></i>Figma</li>
                    <li><i class="fas fa-check"></i>Framer</li>
                    <li><i class="fas fa-check"></i>HTML-5</li>
                    <li><i class="fas fa-check"></i>CSS</li>
                    <li><i class="fas fa-check"></i>Javascript</li>
                </ul>
            </div>
            
            <div class="card-2">
                <h3><span class="part1">UX</span><span class="part2">Skills</span></h3>
                <ul>
                    <li><i class="fas fa-check"></i>Wireframing</li>
                    <li><i class="fas fa-check"></i>Prototyping</li>
                    <li><i class="fas fa-check"></i>Flow</li>
                    <li><i class="fas fa-check"></i>Responsive Design</li>
                    <li><i class="fas fa-check"></i>User Research</li>
                </ul>
            </div>

            <div class="card-3">
                <h3><span class="part1">Visual</span><span class="part2">Skills</span></h3>
                <ul>
                    <li><i class="fas fa-check"></i>User Interface Design / UI Design</li>
                    <li><i class="fas fa-check"></i>Typography</li>
                    <li><i class="fas fa-check"></i>Colors Theory</li>
                    <li><i class="fas fa-check"></i>Design Consistency</li>
                    <li><i class="fas fa-check"></i>Micro-Interactions</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="case-studies">
        <div class="case-header">
            <h2><span class="part1">My Case</span><span class="part2">  Studies</span></h2>
            <p>Each project here reflects my process from understanding user needs to crafting intuitive interfaces. 
                These case studies highlight my skills in UX thinking, clean UI design, and building experiences that actually work.</p>
        </div>

        <div class="case-cards-down">
            <div class="casestudy-1">
                <div class="card-img">
                    <img src="images/case1/Fitverse.png" alt="FitnessVerseApp">

                </div>
                <div class="card-contents">
                    <div class="card-header">
                        <h3>Case study-1:<span class="part1">Fitness</span><span class="part2">Verse</span></h3>
                    </div>
                    <p class="card-description">
                        A clean, intuitive mobile app interface for tracking workouts, goals, and progress. 
                        Designed with clarity, motivation, and usability in mind. <a href="casestudy1.php">Read More......</a> 
                    </p>
                    <div class="card-tags">
                        <span class="tag">UI Design</span>
                        <span class="tag">Mobile Design</span>
                        <span class="tag">Mobile App</span>
                        <span class="tag">Health & Fitness</span>
                        <span class="tag">FItness App</span>
                    </div>
                </div>
            </div>
            <div class="casestudy-2">
                <div class="card-img">
                    <img src="images/case2/Schoolapp.png" alt="SchoolApp">

                </div>
                <div class="card-contents">
                    <div class="card-header">
                        <h3>Case study-2:<span class="part1">College</span><span class="part2">App</span></h3>
                    </div>
                    <p class="card-description">
                       A mobile-first design focused on improving how students interact with their college experience
                       from accessing daily schedules to…  <a href="casestudy2.php">Read More......</a> 
                    </p>
                    <div class="card-tags">
                        <span class="tag">UI Design</span>
                        <span class="tag">Mobile Design</span>
                        <span class="tag">Mobile App</span>
                        <span class="tag">Eduction</span>
                        <span class="tag">Education App</span>
                    </div>
                </div>
            </div>
            <div class="casestudy-3">
                <div class="card-img">
                    <img src="images/case3/Techspirefoods.png" alt="TechspireFoods">

                </div>
                <div class="card-contents">
                    <div class="card-header">
                        <h3>Case study-3:<span class="part1">Techspire</span><span class="part2">Foods</span></h3>
                    </div>
                    <p class="card-description">
                       Designed during Techspark 1.0 Hackathon, this responsive restaurant website focuses on quick navigation...   
                       <a href="casestudy3.php">Read More......</a> 
                    </p>
                    <div class="card-tags">
                        <span class="tag">UI Design</span>
                        <span class="tag">Website Design</span>
                        <span class="tag">Website</span>
                        <span class="tag">Hackathon Project</span>
                        <span class="tag">Restaurant Website</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="view-more-container">
            <button class="view-more-btn" onclick="window.location.href='myworks.php'">View More Case Studies<i class="fas fa-arrow-right"></i></button>
        </div>

    </section>

    <section class="reviews">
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
        <div class="view-more-reviews">
            <button class="view-more-btn" onclick="window.location.href='reviews.php'">View More Reviews<i class="fas fa-arrow-right"></i></button>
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
