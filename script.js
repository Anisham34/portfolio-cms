//Working Resume Button
function openDriveFile(){
    const fileUrl = "https://drive.google.com/file/d/1yMsST7tfkEdU0TyDjSC4OgStJFrFHpX5/view?usp=sharing";
    window.open(fileUrl, "_blank");
}


document.addEventListener('DOMContentLoaded', function() {
    //Active Navigation
    const currentpage = window.location.pathname.split('/').pop(); 
    console.log("currentpage:", currentpage);

    const navLinks = document.querySelectorAll('.nav-links a');
    console.log("Found", navLinks.length, "navigation links");

    for (let i  = 0 ; i < navLinks.length; i++){
        const link = navLinks[i];
        const linkpage = link.getAttribute('href');
        console.log("Link:", linkpage, "Current:", currentpage);
        
        if (linkpage == currentpage){
        link.classList.add('active');
        console.log("Added active class to", linkpage);
        }
        else if ((currentpage === '' || currentpage === 'index.php') && linkpage === 'home.php') {
            link.classList.add('active');
            console.log("Home page detected! Active class on home link");
        }
        else if (currentpage === 'home.php' && linkpage === 'home.php') {
            link.classList.add('active');
            console.log("Added active class to home link");
        }

    }  

    //Back To Top Button
    const backToTopBtn = document.createElement('button');
    backToTopBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
    backToTopBtn.className = 'back-to-top';
    document.body.appendChild(backToTopBtn);
    console.log("Button created:", backToTopBtn);
    console.log("Button added to body"); 

    window.addEventListener('scroll', function(){
        const scrollPosition = window.scrollY;

        console.log("Scrolled:", scrollPosition, "pixels");

        if (scrollPosition>300){
            backToTopBtn.style.display = 'flex';
            console.log("showing button");
        }
        else{
            backToTopBtn.style.display = 'none';
            console.log("Hiding button");
        }
    });

    backToTopBtn.addEventListener('click', function(){
        console.log("Back to top clicked!");

         window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    })

    //Contact Form
    const contactForm = document.getElementById('ContactForm');

    if (contactForm) {
        contactForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            const name = document.getElementById('name');
            const email = document.getElementById('email');
            const phone = document.getElementById('phone');
            const message = document.getElementById('message');
            const projectType = document.getElementById('ProjectType');
        
            let isValid = true;
            let errorMessage = '';
        
            if (name.value.trim() === '') {
                isValid = false;
                errorMessage += '• Please enter your name.\n';
                name.style.border = '2px solid red';
            } 
            else {
            name.style.border = '1px solid #ddd';
            }
        
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email.value)) {
                isValid = false;
                errorMessage += '• Please enter a valid email address.\n';
                email.style.border = '2px solid red';
            } 
            else {
            email.style.border = '1px solid #ddd';
            }
        
            if (phone.value.trim() === '' || phone.value.length < 10) {
                isValid = false;
                errorMessage += '• Please enter a valid phone number (at least 10 digits).\n';
                phone.style.border = '2px solid red';
            } 
            else {
            phone.style.border = '1px solid #ddd';
            }
        
            if (message.value.trim() === '') {
                isValid = false;
                errorMessage += '• Please enter your message.\n';
                message.style.border = '2px solid red';
            } 
            else {
                message.style.border = '1px solid #ddd';
            }
        
            if (isValid) {
                alert('Thank you for your message! I will get back to you soon.');
                contactForm.reset();
            } 
            else {
                alert('Please fix:\n\n' + errorMessage);
            }   
        });
    
        const formInputs = document.querySelectorAll('#ContactForm input, #ContactForm textarea, #ContactForm select');
        for (let i = 0; i < formInputs.length; i++) {
            formInputs[i].addEventListener('input', function() {
                this.style.border = '1px solid #ddd';
            });
        }
    }

    //Auto copyright date update 

    const copyrightElement = document.querySelector('.copyright-section p');
    
    if (copyrightElement){
        const currentYear = new Date().getFullYear();
        const originalText = copyrightElement.innerHTML;
        const updatedText = originalText.replace(/\d{4}/, currentYear);

        copyrightElement.innerHTML = updatedText;
        console.log("Copyright year updated to:", currentYear);
    }

    


});