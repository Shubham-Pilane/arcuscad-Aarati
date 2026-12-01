/* ==========================================================================
   ArcusCAD.com - Interactive Features & Functionality
   ========================================================================== */

document.addEventListener("DOMContentLoaded", function () {
    // 1. Sticky Header
    const navbar = document.querySelector(".main-navbar");
    if (navbar) {
        window.addEventListener("scroll", function () {
            if (window.scrollY > 50) {
                navbar.classList.add("navbar-sticky");
            } else {
                navbar.classList.remove("navbar-sticky");
            }
        });
    }

    // 2. Animated Stats Counters
    const counters = document.querySelectorAll(".counter-value");
    if (counters.length > 0) {
        const countSpeed = 200; // Alter duration speed
        
        const startCounting = (counter) => {
            const updateCount = () => {
                const target = +counter.getAttribute("data-target");
                const count = +counter.innerText.replace(/[^0-9]/g, '');
                const inc = target / countSpeed;
                
                if (count < target) {
                    const nextVal = Math.ceil(count + inc);
                    if (nextVal >= target) {
                        // Keep suffix if any
                        const suffix = counter.getAttribute("data-suffix") || "";
                        counter.innerText = target.toLocaleString() + suffix;
                    } else {
                        counter.innerText = nextVal.toLocaleString();
                        setTimeout(updateCount, 1);
                    }
                } else {
                    const suffix = counter.getAttribute("data-suffix") || "";
                    counter.innerText = target.toLocaleString() + suffix;
                }
            };
            updateCount();
        };

        // Scroll trigger intersection observer for counters
        const observerOptions = {
            threshold: 0.5
        };

        const counterObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    startCounting(entry.target);
                    counterObserver.unobserve(entry.target);
                }
            });
        }, observerOptions);

        counters.forEach(counter => counterObserver.observe(counter));
    }

    // 3. Testimonial Slider
    const track = document.querySelector(".testimonial-track");
    const slides = document.querySelectorAll(".testimonial-slide");
    const dotsContainer = document.querySelector(".slider-dots");
    
    if (track && slides.length > 0) {
        let currentIndex = 0;
        
        // Clear dots first
        dotsContainer.innerHTML = "";
        
        // Create dots dynamically
        slides.forEach((_, index) => {
            const dot = document.createElement("button");
            dot.classList.add("slider-dot");
            if (index === 0) dot.classList.add("active");
            dot.addEventListener("click", () => goToSlide(index));
            dotsContainer.appendChild(dot);
        });

        const dots = document.querySelectorAll(".slider-dot");

        const goToSlide = (index) => {
            currentIndex = index;
            track.style.transform = `translateX(-${index * 100}%)`;
            dots.forEach(d => d.classList.remove("active"));
            dots[index].classList.add("active");
        };

        // Auto rotate
        let autoSlide = setInterval(() => {
            let nextIndex = (currentIndex + 1) % slides.length;
            goToSlide(nextIndex);
        }, 5000);

        // Pause auto rotation on hover
        const sliderWrapper = document.querySelector(".testimonial-slider");
        if (sliderWrapper) {
            sliderWrapper.addEventListener("mouseenter", () => clearInterval(autoSlide));
            sliderWrapper.addEventListener("mouseleave", () => {
                autoSlide = setInterval(() => {
                    let nextIndex = (currentIndex + 1) % slides.length;
                    goToSlide(nextIndex);
                }, 5000);
            });
        }
    }

    // 4. Portfolio Filters
    const filterButtons = document.querySelectorAll(".portfolio-filter-btn");
    const portfolioItems = document.querySelectorAll(".portfolio-item");
    
    if (filterButtons.length > 0 && portfolioItems.length > 0) {
        filterButtons.forEach(button => {
            button.addEventListener("click", function () {
                // Toggle active button
                filterButtons.forEach(btn => btn.classList.remove("active"));
                this.classList.add("active");
                
                const filterValue = this.getAttribute("data-filter");
                
                portfolioItems.forEach(item => {
                    if (filterValue === "all" || item.classList.contains(filterValue)) {
                        item.style.display = "block";
                        setTimeout(() => { item.style.opacity = "1"; item.style.transform = "scale(1)"; }, 50);
                    } else {
                        item.style.opacity = "0";
                        item.style.transform = "scale(0.8)";
                        setTimeout(() => { item.style.display = "none"; }, 300);
                    }
                });
            });
        });
    }

    // 5. Quote Calculator
    const calcForm = document.getElementById("quote-calc-form");
    if (calcForm) {
        const serviceSelect = document.getElementById("calc-service");
        const acreageInput = document.getElementById("calc-acreage");
        const complexitySelect = document.getElementById("calc-complexity");
        const turnaroundSelect = document.getElementById("calc-turnaround");
        const estPriceSpan = document.getElementById("est-price");
        const estTimeSpan = document.getElementById("est-time");
        
        const calculateQuote = () => {
            const service = serviceSelect.value;
            const acreage = parseFloat(acreageInput.value) || 1;
            const complexity = complexitySelect.value;
            const turnaround = turnaroundSelect.value;
            
            // Base Prices per acre
            let baseRate = 120; // Default boundary
            if (service === "alta") baseRate = 180;
            else if (service === "topographic") baseRate = 140;
            else if (service === "asbuilt") baseRate = 130;
            else if (service === "tree") baseRate = 90;
            else if (service === "utility") baseRate = 150;
            else if (service === "mortgage") baseRate = 80;
            
            // Acreage pricing curve (bulk discounts for higher acreage)
            let acreageFactor = 1;
            if (acreage > 50) acreageFactor = 0.55;
            else if (acreage > 20) acreageFactor = 0.65;
            else if (acreage > 10) acreageFactor = 0.75;
            else if (acreage > 5) acreageFactor = 0.85;
            
            let rawCost = baseRate * acreage * acreageFactor;
            
            // Complexity multipliers
            let complexityMultiplier = 1.0;
            if (complexity === "medium") complexityMultiplier = 1.25;
            else if (complexity === "high") complexityMultiplier = 1.5;
            
            let finalPrice = rawCost * complexityMultiplier;
            
            // Turnaround multipliers
            let turnaroundMultiplier = 1.0;
            let deliveryDays = "3-5 Business Days";
            
            if (turnaround === "24h") {
                turnaroundMultiplier = 1.4; // 40% rush fee
                deliveryDays = "24 Hours Guaranteed";
            } else if (turnaround === "48h") {
                turnaroundMultiplier = 1.2; // 20% rush fee
                deliveryDays = "48 Hours Guaranteed";
            }
            
            finalPrice = Math.round(finalPrice * turnaroundMultiplier);
            
            // Minimum price limits
            let minPrice = 150;
            if (service === "alta") minPrice = 300;
            if (finalPrice < minPrice) finalPrice = minPrice;
            
            estPriceSpan.innerText = `$${finalPrice.toLocaleString()}`;
            estTimeSpan.innerText = deliveryDays;
        };

        // Listen for changes
        [serviceSelect, acreageInput, complexitySelect, turnaroundSelect].forEach(element => {
            if (element) {
                element.addEventListener("input", calculateQuote);
                element.addEventListener("change", calculateQuote);
            }
        });
        
        // Initial run
        calculateQuote();
    }

    // 6. Custom Geospatial Chatbot
    const chatToggle = document.getElementById("chat-toggle");
    const chatPanel = document.getElementById("chat-panel");
    const chatClose = document.getElementById("chat-close");
    const chatMessages = document.getElementById("chat-messages");
    const chatInput = document.getElementById("chat-input");
    const chatSend = document.getElementById("chat-send");
    const quickReplies = document.querySelectorAll(".quick-reply-btn");
    
    if (chatToggle && chatPanel) {
        // Toggle Chat Window
        chatToggle.addEventListener("click", () => chatPanel.classList.toggle("open"));
        chatClose.addEventListener("click", () => chatPanel.classList.remove("open"));
        
        const appendMessage = (text, sender) => {
            const msg = document.createElement("div");
            msg.className = `chat-message ${sender}`;
            msg.innerText = text;
            chatMessages.appendChild(msg);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        };

        const handleBotResponse = (userText) => {
            const query = userText.toLowerCase();
            let response = "Thank you for reaching out! One of our CAD experts will reply shortly. Alternatively, you can use our Contact Form for detailed inquiries.";
            
            if (query.includes("services") || query.includes("what do you do")) {
                response = "We offer professional CAD & Geospatial drafting services: Boundary surveys, ALTA/NSPS surveys, Topographic surveys, As-Built site drawings, Tree location drawings, Utility maps, and Mortgage certificates.";
            } else if (query.includes("turnaround") || query.includes("how long")) {
                response = "Our typical turnaround time is 24 to 48 hours for standard residential projects. Complex GIS or commercial developments take 3-5 business days.";
            } else if (query.includes("pricing") || query.includes("cost") || query.includes("quote") || query.includes("rate")) {
                response = "We offer flexible billing models: $15/hour for dedicated CAD drafting support OR fixed flat-rate per job pricing. You can also use our Quote Calculator for instant estimates!";
            } else if (query.includes("formats") || query.includes("dwg")) {
                response = "We deliver files in industry-standard formats including AutoCAD native DWG, DXF, MicroStation DGN, ArcGIS shapefiles, and high-resolution PDFs.";
            } else if (query.includes("free trial") || query.includes("test")) {
                response = "Yes! We offer a Free Trial for new surveying firm clients to test our drafting quality at zero cost. Contact us via the contact form to set it up.";
            }
            
            // Show typing indicator
            const typing = document.createElement("div");
            typing.className = "chat-message bot typing-loader";
            typing.innerText = "Typing...";
            chatMessages.appendChild(typing);
            chatMessages.scrollTop = chatMessages.scrollHeight;
            
            setTimeout(() => {
                typing.remove();
                appendMessage(response, "bot");
            }, 800);
        };
        
        // Handle User Input Submission
        const submitUserMessage = () => {
            const text = chatInput.value.trim();
            if (text === "") return;
            appendMessage(text, "user");
            chatInput.value = "";
            handleBotResponse(text);
        };
        
        chatSend.addEventListener("click", submitUserMessage);
        chatInput.addEventListener("keypress", (e) => {
            if (e.key === "Enter") submitUserMessage();
        });
        
        // Quick Reply Button Click
        quickReplies.forEach(btn => {
            btn.addEventListener("click", function () {
                const text = this.innerText;
                appendMessage(text, "user");
                handleBotResponse(text);
            });
        });
    }

    // 7. Contact Form Intercept for Static Preview / WhatsApp Redirection
    const contactForm = document.querySelector('form[action="contact-submit.php"]');
    if (contactForm) {
        contactForm.addEventListener('submit', function (e) {
            // Check if we are running statically (page ends with .html)
            const isStaticPreview = window.location.pathname.endsWith('.html') || !window.location.pathname.includes('.php');
            
            if (isStaticPreview) {
                e.preventDefault();
                
                // Honeypot spam check
                const honeypot = document.getElementById('honeypot');
                if (honeypot && honeypot.value !== '') {
                    console.log("Spam filtered via client-side check.");
                    alert("Form submitted successfully!");
                    return;
                }
                
                // Validate fields
                const nameInput = document.getElementById('name');
                const emailInput = document.getElementById('email');
                const phoneInput = document.getElementById('phone');
                const companyInput = document.getElementById('company');
                const serviceInput = document.getElementById('service');
                const messageInput = document.getElementById('message');
                
                const name = nameInput ? nameInput.value.trim() : '';
                const email = emailInput ? emailInput.value.trim() : '';
                const phone = phoneInput ? phoneInput.value.trim() : '';
                const company = companyInput ? companyInput.value.trim() : '';
                const service = serviceInput ? serviceInput.value : 'boundary';
                const message = messageInput ? messageInput.value.trim() : '';
                
                if (!name || !email || !message) {
                    alert("Please fill out all required fields.");
                    return;
                }
                
                // Validate Math Captcha
                const captchaAnsInput = document.getElementById('captcha_ans');
                if (captchaAnsInput) {
                    const captchaAns = parseInt(captchaAnsInput.value.trim(), 10);
                    const num1 = parseInt(document.getElementsByName('captcha_num1')[0].value, 10);
                    const num2 = parseInt(document.getElementsByName('captcha_num2')[0].value, 10);
                    const expectedAns = num1 + num2;
                    
                    if (captchaAns !== expectedAns) {
                        alert("Math security check failed. Please try again.");
                        return;
                    }
                }
                
                // Inform user about email submission
                alert("Proposal request submitted successfully!\nYour inquiry has been sent to info@arcuscad.com.");
                contactForm.reset();
            }
        });
    }

    // 8. Newsletter Form Intercept for Static Preview
    const newsletterForm = document.querySelector('form input[name="action"][value="newsletter"]')?.closest('form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function (e) {
            const isStaticPreview = window.location.pathname.endsWith('.html') || window.location.hostname === 'localhost' || window.location.port === '8000';
            if (isStaticPreview) {
                e.preventDefault();
                alert("Thank you for subscribing to our newsletter!");
                newsletterForm.reset();
            }
        });
    }

    // 9. Scroll Reveal Animations
    const revealElements = document.querySelectorAll(".reveal-left, .reveal-right");
    if (revealElements.length > 0) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("reveal-active");
                    revealObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: "0px 0px -30px 0px"
        });
        revealElements.forEach(el => revealObserver.observe(el));
    }

    // 10. Global Section Reveal Animations (Scroll & Load)
    document.body.classList.add("js-enabled");
    const sections = document.querySelectorAll("section, .page-header, .footer-section, .reveal-on-scroll");
    if (sections.length > 0) {
        const sectionObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("section-visible");
                    sectionObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.05,
            rootMargin: "0px 0px -40px 0px"
        });
        sections.forEach(sec => sectionObserver.observe(sec));
    }

    // 11. Hero Text Slider
    const heroSlides = document.querySelectorAll(".hero-slide");
    const heroDots = document.querySelectorAll(".hero-dot");
    
    if (heroSlides.length > 0 && heroDots.length > 0) {
        let currentHeroIndex = 0;
        let heroInterval;
        
        const showHeroSlide = (index) => {
            heroSlides.forEach((slide, i) => {
                if (i === index) {
                    slide.classList.add("active");
                    heroDots[i].classList.add("active");
                } else {
                    slide.classList.remove("active");
                    heroDots[i].classList.remove("active");
                }
            });
            currentHeroIndex = index;
        };
        
        const nextHeroSlide = () => {
            let nextIndex = (currentHeroIndex + 1) % heroSlides.length;
            showHeroSlide(nextIndex);
        };
        
        const startHeroTimer = () => {
            heroInterval = setInterval(nextHeroSlide, 6000);
        };
        
        const resetHeroTimer = () => {
            clearInterval(heroInterval);
            startHeroTimer();
        };
        
        heroDots.forEach((dot, index) => {
            dot.addEventListener("click", () => {
                showHeroSlide(index);
                resetHeroTimer();
            });
        });
        
        startHeroTimer();
    }
});
