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

    <section class="herosection">
        <div class="info-content-left">
            <h2> <span class="part1">About</span><span class="part2">Me</span></h2>
            <h3>UI UX Designer</h3>
            <h1>Anisham Lamichhane</h1>
            <p>I'm a UI/UX designer based in Nepal, focused on creating clean, intuitive digital experiences that make technology feel simple and human. 
                With a deep interest in user behavior and visual clarity, I design interfaces that are not just functional but enjoyable to use. 
                Alongside UI/UX, I also explore digital art as a creative geek, helping me bring a unique visual touch to every project I work on.
            </p>
            <div class="button-container">
                <button onclick="window.location.href='myworks.php'">View My Works</button>
                <button onclick="window.location.href='contact.php'">Contact Me</button>
            </div>
            
        </div>
        <div class="profile-photo-right">
            <img src="images/profileimage.png" alt="Profile-photo">
        </div>
    </section>

    <section class="myjourney">
        <div class="journey-content-left">
            <h3><span class="part1">Who am</span><span class="part2">I?</span></h3>
            <p>Ever since childhood, I’ve been passionate about art from sketching characters to imagining visual worlds. 
                That creative instinct stayed with me as I explored various paths in the IT field, trying to find the one that truly felt like mine. 
                Eventually, I found it in UI/UX design — where creativity meets purpose.</p>
            <p>Today, I’m a UI/UX designer and digital artist based in Nepal, focused on crafting interfaces that feel human, intuitive, and visually clean. 
                My journey into design wasn’t a straight line, but each step helped me build a strong foundation in user thinking and visual clarity.</p>
            <p>I love translating complex ideas into simple, beautiful user experiences — from wireframes and flows to detailed visual systems.
                Alongside design, digital art remains my personal playground, where I experiment and bring extra personality to my work.
                Whether it’s a full-time role, freelance project, or creative collaboration — 
                I’m always open to connecting with people who believe in thoughtful, user-centered design.</p>
        </div>

        <div class="arts-content-right">
            <img src="images/artworks.png" alt="artworks">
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
