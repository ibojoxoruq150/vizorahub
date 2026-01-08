<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VizoraHub Bagels - Fresh Artisan Bagels Daily | Best Bagel Shop</title>
    <meta name="description" content="VizoraHub Bagels offers fresh handcrafted bagels daily with authentic recipes. From classic sesame to everything bagels, taste the difference quality makes. Click here to continue exploring our delicious varieties and discover why we're the neighborhood's favorite bagel destination.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .main-wrapper-bg47x {
            font-family: 'Georgia', serif;
            line-height: 1.6;
            color: #2c3e50;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        .header-nav-section-k9m {
            background: #8b4513;
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-container-p3q {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo-brand-z8w {
            color: #fff;
            font-size: 2.2rem;
            font-weight: bold;
            text-decoration: none;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .nav-menu-list-r5t {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-link-item-d7y {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 5px;
        }

        .nav-link-item-d7y:hover {
            background: rgba(255,255,255,0.2);
            color: #ffd700;
        }

        .hero-banner-section-m4n {
            background: url('https://images.pexels.com/photos/1775043/pexels-photo-1775043.jpeg') center/cover;
            height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .hero-overlay-x6b {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(139, 69, 19, 0.7);
        }

        .hero-content-wrapper-l2s {
            text-align: center;
            color: white;
            z-index: 2;
            position: relative;
            max-width: 800px;
            padding: 2rem;
        }

        .hero-title-main-v9c {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.5);
            animation: fadeInUp 1s ease-out;
        }

        .hero-subtitle-q1f {
            font-size: 1.4rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta-button-primary-h8j {
            background: #ff6b35;
            color: white;
            padding: 1rem 2.5rem;
            border: none;
            border-radius: 50px;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(255, 107, 53, 0.4);
        }

        .cta-button-primary-h8j:hover {
            background: #e55a2b;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 107, 53, 0.6);
        }

        .content-section-wrapper-a3u {
            max-width: 1200px;
            margin: 0 auto;
            padding: 4rem 2rem;
        }

        .section-block-style-w7i {
            background: white;
            margin: 3rem 0;
            padding: 3rem;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .section-block-style-w7i:hover {
            transform: translateY(-5px);
        }

        .section-title-heading-e4r {
            font-size: 2.5rem;
            color: #8b4513;
            margin-bottom: 1.5rem;
            text-align: center;
            position: relative;
        }

        .section-title-heading-e4r::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: #ff6b35;
            margin: 1rem auto;
            border-radius: 2px;
        }

        .content-text-block-j6k {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #555;
            margin-bottom: 2rem;
        }

        .image-content-holder-n9p {
            text-align: center;
            margin: 2rem 0;
        }

        .content-image-style-t5y {
            max-width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .grid-layout-container-u8m {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }

        .grid-item-card-b2x {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 10px;
            border-left: 5px solid #ff6b35;
            transition: all 0.3s ease;
        }

        .grid-item-card-b2x:hover {
            background: #fff;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .card-title-style-c7v {
            font-size: 1.5rem;
            color: #8b4513;
            margin-bottom: 1rem;
        }

        .reviews-container-f3q {
            background: #2c3e50;
            color: white;
            padding: 4rem 2rem;
            margin: 3rem 0;
            border-radius: 15px;
        }

        .review-item-block-g9s {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            margin: 1.5rem 0;
            border-radius: 10px;
            border-left: 4px solid #ffd700;
        }

        .reviewer-name-style-i4t {
            font-weight: bold;
            color: #ffd700;
            margin-top: 1rem;
        }

        .footer-section-main-o6w {
            background: #1a252f;
            color: white;
            padding: 3rem 2rem 1rem;
            margin-top: 4rem;
        }

        .footer-content-grid-s1z {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .footer-column-block-k5n {
            margin-bottom: 2rem;
        }

        .footer-title-heading-y7m {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            color: #ffd700;
        }

        .contact-link-phone-x2q {
            color: #ff6b35;
            text-decoration: none;
            font-weight: bold;
        }

        .contact-link-phone-x2q:hover {
            color: #ffd700;
        }

        .modal-overlay-bg-p8r {
            display: none;
            position: fixed;
            z-index: 10000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.7);
        }

        .modal-content-box-q4s {
            background-color: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 10px;
            width: 80%;
            max-width: 800px;
            max-height: 80vh;
            overflow-y: auto;
            position: relative;
        }

        .modal-close-btn-w9t {
            color: #aaa;
            float: right;
            font-size: 2rem;
            font-weight: bold;
            cursor: pointer;
            position: absolute;
            right: 1rem;
            top: 1rem;
        }

        .modal-close-btn-w9t:hover {
            color: #000;
        }

        .continue-link-style-z3x {
            background: #28a745;
            color: white;
            padding: 0.8rem 1.5rem;
            text-decoration: none;
            border-radius: 25px;
            display: inline-block;
            margin: 1rem 0;
            transition: all 0.3s ease;
            font-weight: bold;
        }

        .continue-link-style-z3x:hover {
            background: #218838;
            transform: scale(1.05);
        }

        .highlight-box-special-d6f {
            background: linear-gradient(45deg, #ffd700, #ffed4e);
            padding: 2rem;
            border-radius: 15px;
            margin: 2rem 0;
            text-align: center;
            box-shadow: 0 5px 20px rgba(255, 215, 0, 0.3);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .timeline-container-v5h {
            position: relative;
            margin: 3rem 0;
        }

        .timeline-item-block-r8k {
            background: white;
            padding: 2rem;
            margin: 2rem 0;
            border-radius: 10px;
            border-left: 5px solid #8b4513;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
        }

        .year-badge-style-m7n {
            background: #ff6b35;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            .nav-menu-list-r5t {
                flex-direction: column;
                gap: 1rem;
            }
            
            .hero-title-main-v9c {
                font-size: 2.5rem;
            }
            
            .nav-container-p3q {
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
</head>
<body class="main-wrapper-bg47x">
    <header class="header-nav-section-k9m">
        <nav class="nav-container-p3q">
            <a href="#home" class="logo-brand-z8w">VizoraHub Bagels</a>
            <ul class="nav-menu-list-r5t">
                <li><a href="#home" class="nav-link-item-d7y">Home</a></li>
                <li><a href="#about-story" class="nav-link-item-d7y">Our Story</a></li>
                <li><a href="#bagel-varieties" class="nav-link-item-d7y">Bagel Varieties</a></li>
                <li><a href="#baking-process" class="nav-link-item-d7y">Baking Process</a></li>
                <li><a href="#community-impact" class="nav-link-item-d7y">Community</a></li>
                <li><a href="#sustainability" class="nav-link-item-d7y">Sustainability</a></li>
                <li><a href="#history-timeline" class="nav-link-item-d7y">History</a></li>
                <li><a href="#customer-reviews" class="nav-link-item-d7y">Reviews</a></li>
                <li><a href="#contact-info" class="nav-link-item-d7y">Contact</a></li>
            </ul>
        </nav>
    </header>

    <section id="home" class="hero-banner-section-m4n">
        <div class="hero-overlay-x6b"></div>
        <div class="hero-content-wrapper-l2s">
            <h1 class="hero-title-main-v9c">Authentic Bagels Made Fresh Daily</h1>
            <p class="hero-subtitle-q1f">Experience the perfect blend of traditional craftsmanship and modern flavors at VizoraHub Bagels</p>
            <a href="#about-story" class="cta-button-primary-h8j">Discover Our Story</a>
        </div>
    </section>

    <div class="content-section-wrapper-a3u">
        <section id="about-story" class="section-block-style-w7i">
            <h2 class="section-title-heading-e4r">Our Bagel Story</h2>
            <div class="content-text-block-j6k">
                <p>At VizoraHub Bagels, we believe that every bagel tells a story of tradition, passion, and community. Our journey began with a simple vision: to create the most authentic and delicious bagels that bring people together around the breakfast table. Each morning, our skilled bakers arrive before dawn to begin the meticulous process of hand-rolling, boiling, and baking our signature bagels.</p>
                
                <div class="highlight-box-special-d6f">
                    <h3>Why Choose VizoraHub Bagels?</h3>
                    <p>We use only the finest ingredients sourced from local suppliers, ensuring every bite delivers exceptional taste and quality. Our commitment to excellence has made us the go-to destination for bagel enthusiasts throughout the community.</p>
                    <a href="#bagel-varieties" class="continue-link-style-z3x">Click Here to Continue Exploring</a>
                </div>
                
                <p>From our classic sesame and everything bagels to innovative seasonal varieties, we craft each bagel with the same dedication and attention to detail that has defined our bakery since day one. Our secret lies in the perfect balance of traditional techniques passed down through generations and modern innovations that enhance flavor and texture.</p>
            </div>
            <div class="image-content-holder-n9p">
                <img src="https://images.pexels.com/photos/4686820/pexels-photo-4686820.jpeg" alt="Fresh bagels being prepared" class="content-image-style-t5y">
            </div>
        </section>

        <section id="bagel-varieties" class="section-block-style-w7i">
            <h2 class="section-title-heading-e4r">Our Signature Bagel Varieties</h2>
            <div class="grid-layout-container-u8m">
                <div class="grid-item-card-b2x">
                    <h3 class="card-title-style-c7v">Classic Collection</h3>
                    <p>Our traditional bagels include plain, sesame, poppy seed, and salt varieties. Each one is carefully crafted using our time-honored recipe that creates the perfect chewy texture with a golden crust. These timeless favorites have been satisfying customers for decades and remain our most popular choices.</p>
                </div>
                <div class="grid-item-card-b2x">
                    <h3 class="card-title-style-c7v">Everything & More</h3>
                    <p>The famous everything bagel loaded with sesame seeds, poppy seeds, dried garlic, dried onion, and coarse salt. We also offer variations like everything with cheese, spicy everything, and our signature VizoraHub everything blend that includes special herbs and spices unique to our bakery.</p>
                </div>
                <div class="grid-item-card-b2x">
                    <h3 class="card-title-style-c7v">Sweet Sensations</h3>
                    <p>Indulge in our cinnamon raisin, blueberry, and chocolate chip bagels. These sweet varieties are perfect for those who enjoy a touch of sweetness in their morning routine. Our bakers carefully fold in fresh ingredients to ensure even distribution and maximum flavor in every bite.</p>
                </div>
                <div class="grid-item-card-b2x">
                    <h3 class="card-title-style-c7v">Artisan Specialties</h3>
                    <p>Explore our unique creations like sun-dried tomato basil, jalapeño cheddar, and whole wheat honey oat. These specialty bagels showcase our creativity and commitment to offering diverse flavors that cater to adventurous palates and dietary preferences.</p>
                </div>
            </div>
            <div class="image-content-holder-n9p">
                <img src="https://images.pexels.com/photos/6605208/pexels-photo-6605208.jpeg" alt="Variety of fresh bagels displayed" class="content-image-style-t5y">
            </div>
            <div class="content-text-block-j6k">
                <p>Each variety is made fresh daily using our proprietary dough recipe that has been perfected over years of experimentation and refinement. We never compromise on quality, which is why our bagels maintain their exceptional taste and texture from the first bite to the last crumb.</p>
                <a href="#baking-process" class="continue-link-style-z3x">Click Here to Continue Learning</a>
            </div>
        </section>

        <section id="baking-process" class="section-block-style-w7i">
            <h2 class="section-title-heading-e4r">The Art of Bagel Making</h2>
            <div class="content-text-block-j6k">
                <p>The creation of a perfect bagel is both an art and a science. At VizoraHub Bagels, our master bakers follow a meticulous process that begins with mixing the finest flour, water, yeast, and salt to create our signature dough. The dough is then allowed to ferment slowly, developing the complex flavors that make our bagels truly exceptional.</p>
                
                <p>After the initial rise, each bagel is hand-shaped and formed into the classic ring shape. This traditional method ensures consistency and allows our bakers to inspect each bagel for quality. The shaped bagels then undergo a second rise before being briefly boiled in water that contains malt syrup, giving them their characteristic chewy texture and shiny exterior.</p>
            </div>
            <div class="image-content-holder-n9p">
                <img src="https://images.pexels.com/photos/5560763/pexels-photo-5560763.jpeg" alt="Baker shaping bagel dough" class="content-image-style-t5y">
            </div>
            <div class="content-text-block-j6k">
                <p>The final step involves baking the bagels in our stone-deck ovens at precisely controlled temperatures. This creates the perfect balance between a crispy exterior and a soft, chewy interior that bagel lovers crave. The entire process takes over 24 hours from start to finish, but the result is worth every minute of careful attention and craftsmanship.</p>
                
                <p>Our commitment to traditional methods combined with modern food safety standards ensures that every bagel meets our exacting quality requirements. We believe that this dedication to excellence is what sets VizoraHub Bagels apart from mass-produced alternatives.</p>
            </div>
        </section>

        <section id="community-impact" class="section-block-style-w7i">
            <h2 class="section-title-heading-e4r">Community Connection</h2>
            <div class="content-text-block-j6k">
                <p>VizoraHub Bagels has always been more than just a bakery – we're an integral part of the community fabric. Since our founding, we've been committed to supporting local initiatives, schools, and charitable organizations. Our community involvement includes sponsoring youth sports teams, providing bagels for school fundraisers, and participating in local food drives.</p>
                
                <p>We source our ingredients from local farmers and suppliers whenever possible, supporting the regional economy and ensuring the freshest possible products. This commitment to local sourcing also reduces our environmental impact and helps us maintain strong relationships with our neighbors and business partners.</p>
            </div>
            <div class="image-content-holder-n9p">
                <img src="https://images.pexels.com/photos/3184183/pexels-photo-3184183.jpeg" alt="Community bakery atmosphere" class="content-image-style-t5y">
            </div>
            <div class="content-text-block-j6k">
                <p>Our bakery serves as a gathering place where neighbors meet, friendships are formed, and community connections are strengthened. We take pride in knowing our regular customers by name and their favorite bagel orders. This personal touch creates a warm, welcoming atmosphere that makes everyone feel like part of the VizoraHub family.</p>
                
                <p>Through our community outreach programs, we've donated thousands of bagels to local food banks and homeless shelters. We believe that good food should be accessible to everyone, and we're committed to doing our part to address food insecurity in our area.</p>
                <a href="#sustainability" class="continue-link-style-z3x">Click Here to Continue Reading</a>
            </div>
        </section>

        <section id="sustainability" class="section-block-style-w7i">
            <h2 class="section-title-heading-e4r">Sustainable Baking Practices</h2>
            <div class="content-text-block-j6k">
                <p>Environmental responsibility is at the core of our operations at VizoraHub Bagels. We've implemented comprehensive sustainability practices that minimize our ecological footprint while maintaining the highest quality standards. Our commitment to the environment extends from ingredient sourcing to waste management and energy conservation.</p>
                
                <p>We use energy-efficient ovens and equipment that reduce our power consumption without compromising baking quality. Our packaging is made from recycled and biodegradable materials, and we encourage customers to bring their own reusable bags. Additionally, we've established a composting program that turns organic waste into nutrient-rich soil for local community gardens.</p>
            </div>
            <div class="grid-layout-container-u8m">
                <div class="grid-item-card-b2x">
                    <h3 class="card-title-style-c7v">Eco-Friendly Packaging</h3>
                    <p>All our packaging materials are either recyclable or compostable. We've eliminated single-use plastics and instead use paper bags made from recycled content and biodegradable containers for our cream cheese and spreads.</p>
                </div>
                <div class="grid-item-card-b2x">
                    <h3 class="card-title-style-c7v">Local Sourcing</h3>
                    <p>By partnering with local farms and suppliers, we reduce transportation emissions while supporting regional agriculture. Our flour comes from mills within 200 miles of our bakery, and our dairy products are sourced from nearby family farms.</p>
                </div>
                <div class="grid-item-card-b2x">
                    <h3 class="card-title-style-c7v">Waste Reduction</h3>
                    <p>We've implemented a zero-waste-to-landfill policy by composting organic waste, recycling all possible materials, and donating unsold bagels to local food assistance programs rather than throwing them away.</p>
                </div>
                <div class="grid-item-card-b2x">
                    <h3 class="card-title-style-c7v">Energy Conservation</h3>
                    <p>Our bakery uses LED lighting throughout, programmable thermostats, and energy-efficient appliances. We've also installed solar panels that provide a significant portion of our electricity needs during peak daylight hours.</p>
                </div>
            </div>
        </section>

        <section id="history-timeline" class="section-block-style-w7i">
            <h2 class="section-title-heading-e4r">Our Journey Through Time</h2>
            <div class="timeline-container-v5h">
                <div class="timeline-item-block-r8k">
                    <span class="year-badge-style-m7n">1987</span>
                    <h3>The Beginning</h3>
                    <p>VizoraHub Bagels was founded by Samuel Kowalski, a third-generation baker who immigrated from Eastern Europe with family recipes and an unwavering commitment to quality. Starting with just a small storefront and a single oven, Samuel began baking bagels using traditional methods passed down through his family.</p>
                </div>
                <div class="timeline-item-block-r8k">
                    <span class="year-badge-style-m7n">1993</span>
                    <h3>First Expansion</h3>
                    <p>Due to overwhelming community support and growing demand, we expanded our original location and added our first employee. This marked the beginning of our transformation from a one-man operation to a true community bakery. We also introduced our first specialty bagels during this period.</p>
                </div>
                <div class="timeline-item-block-r8k">
                    <span class="year-badge-style-m7n">2001</span>
                    <h3>Award Recognition</h3>
                    <p>VizoraHub Bagels received the "Best Local Bakery" award from the Regional Food Association, recognizing our commitment to quality and community service. This recognition helped establish our reputation beyond the immediate neighborhood and attracted customers from across the region.</p>
                </div>
                <div class="timeline-item-block-r8k">
                    <span class="year-badge-style-m7n">2008</span>
                    <h3>Sustainability Initiative</h3>
                    <p>We launched our comprehensive environmental sustainability program, becoming one of the first bakeries in the area to implement eco-friendly practices. This included switching to renewable energy sources, implementing waste reduction programs, and partnering with local organic farms.</p>
                </div>
                <div class="timeline-item-block-r8k">
                    <span class="year-badge-style-m7n">2015</span>
                    <h3>Second Generation</h3>
                    <p>Samuel's daughter Maria joined the business as head baker, bringing fresh ideas while maintaining the traditional quality that customers love. Under her leadership, we introduced several new specialty varieties and modernized our production processes without compromising our artisanal approach.</p>
                </div>
                <div class="timeline-item-block-r8k">
                    <span class="year-badge-style-m7n">2020</span>
                    <h3>Community Support</h3>
                    <p>During challenging times, our community rallied around VizoraHub Bagels, and we responded by launching our "Bagels for Heroes" program, providing free bagels to healthcare workers, teachers, and first responders. This initiative strengthened our bond with the community and demonstrated our shared values.</p>
                </div>
                <div class="timeline-item-block-r8k">
                    <span class="year-badge-style-m7n">2023</span>
                    <h3>Modern Era</h3>
                    <p>Today, VizoraHub Bagels continues to thrive as a family-owned business that balances tradition with innovation. We've maintained our commitment to handcrafted quality while embracing modern sustainability practices and community engagement initiatives that define our mission for the future.</p>
                </div>
            </div>
            <div class="image-content-holder-n9p">
                <img src="https://images.pexels.com/photos/4109743/pexels-photo-4109743.jpeg" alt="Historical bakery photos" class="content-image-style-t5y">
            </div>
        </section>

        <section id="customer-reviews" class="reviews-container-f3q">
            <h2 class="section-title-heading-e4r" style="color: white;">What Our Customers Say</h2>
            <div class="review-item-block-g9s">
                <p>"I've been coming to VizoraHub Bagels for over fifteen years, and they never disappoint. The everything bagels are absolutely perfect – crispy on the outside, chewy on the inside, and loaded with just the right amount of toppings. The staff always remembers my order and greets me with a smile."</p>
                <div class="reviewer-name-style-i4t">- Margaret Thompson, Local Resident</div>
            </div>
            <div class="review-item-block-g9s">
                <p>"As someone who grew up in New York, I'm very particular about my bagels. VizoraHub Bagels exceeds my expectations every time. Their sesame bagels remind me of the authentic bagel shops from my childhood. The quality is consistently outstanding, and you can taste the difference that comes from using traditional methods."</p>
                <div class="reviewer-name-style-i4t">- Robert Chen, Food Enthusiast</div>
            </div>
            <div class="review-item-block-g9s">
                <p>"The cinnamon raisin bagels from VizoraHub are my weekend treat. They're perfectly sweet without being overwhelming, and the raisins are plump and flavorful. I also appreciate their commitment to sustainability and community involvement. It feels good to support a business that cares about more than just profits."</p>
                <div class="reviewer-name-style-i4t">- Jennifer Martinez, Environmental Advocate</div>
            </div>
            <div class="review-item-block-g9s">
                <p>"I discovered VizoraHub Bagels when I moved to the area three years ago, and it quickly became part of my morning routine. The plain bagels are perfect for my daily breakfast, and the staff has become like family. They even remembered my order when I came back after a month-long business trip!"</p>
                <div class="reviewer-name-style-i4t">- David Wilson, Regular Customer</div>
            </div>
            <div class="review-item-block-g9s">
                <p>"The jalapeño cheddar bagels are incredible! I love spicy food, and these have just the right amount of heat balanced with creamy cheese. VizoraHub Bagels has ruined me for chain bagel shops – nothing else compares to the quality and flavor they deliver every single day."</p>
                <div class="reviewer-name-style-i4t">- Amanda Rodriguez, Spice Lover</div>
            </div>
            <a href="#contact-info" class="continue-link-style-z3x">Click Here to Continue to Contact</a>
        </section>

        <section id="contact-info" class="section-block-style-w7i">
            <h2 class="section-title-heading-e4r">Visit Us Today</h2>
            <div class="content-text-block-j6k">
                <p>Experience the VizoraHub Bagels difference for yourself. Our friendly staff is ready to help you discover your new favorite bagel variety and answer any questions about our baking process, ingredients, or community initiatives. We're open early to serve fresh bagels throughout the day.</p>
                
                <div class="highlight-box-special-d6f">
                    <h3>Store Hours</h3>
                    <p><strong>Monday - Friday:</strong> 6:00 AM - 3:00 PM<br>
                    <strong>Saturday:</strong> 6:30 AM - 4:00 PM<br>
                    <strong>Sunday:</strong> 7:00 AM - 2:00 PM</p>
                    <p>Fresh bagels are available all day, but arrive early for the best selection of specialty varieties!</p>
                </div>
                
                <p>Whether you're grabbing a quick breakfast on your way to work, planning a weekend brunch, or looking for the perfect addition to your next gathering, VizoraHub Bagels has something special waiting for you. Come taste the tradition, quality, and community spirit that makes us unique.</p>
            </div>
            <div class="image-content-holder-n9p">
                <img src="https://images.pexels.com/photos/4253312/pexels-photo-4253312.jpeg" alt="Welcoming bakery storefront" class="content-image-style-t5y">
            </div>
        </section>
    </div>

    <footer class="footer-section-main-o6w">
        <div class="footer-content-grid-s1z">
            <div class="footer-column-block-k5n">
                <h3 class="footer-title-heading-y7m">Contact Information</h3>
                <p>VizoraHub Bagels</p>
                <p>847 Maple Street</p>
                <p>Riverside, CA 92503</p>
                <p>Phone: <a href="tel:+19515557842" class="contact-link-phone-x2q">(951) 555-7842</a></p>
                <p>Email: info@vizorahub.com</p>
            </div>
            <div class="footer-column-block-k5n">
                <h3 class="footer-title-heading-y7m">Quick Links</h3>
                <p><a href="#" onclick="showModal('privacy')" style="color: #ff6b35; text-decoration: none;">Privacy Policy</a></p>
                <p><a href="#" onclick="showModal('terms')" style="color: #ff6b35; text-decoration: none;">Terms of Service</a></p>
                <p><a href="#about-story" style="color: #ff6b35; text-decoration: none;">Our Story</a></p>
                <p><a href="#sustainability" style="color: #ff6b35; text-decoration: none;">Sustainability</a></p>
            </div>
            <div class="footer-column-block-k5n">
                <h3 class="footer-title-heading-y7m">Follow Our Journey</h3>
                <p>Stay connected with VizoraHub Bagels for daily fresh updates, seasonal specials, and community events. Join our family of bagel enthusiasts who appreciate authentic quality and traditional craftsmanship.</p>
            </div>
            <div class="footer-column-block-k5n">
                <h3 class="footer-title-heading-y7m">Business Hours</h3>
                <p>Monday - Friday: 6:00 AM - 3:00 PM</p>
                <p>Saturday: 6:30 AM - 4:00 PM</p>
                <p>Sunday: 7:00 AM - 2:00 PM</p>
                <p style="margin-top: 1rem; font-style: italic;">Fresh bagels baked daily using traditional methods</p>
            </div>
        </div>
        <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #444; color: #aaa;">
            <p>&copy; 2024 VizoraHub Bagels. All rights reserved. Crafted with passion for our community.</p>
        </div>
    </footer>

    <!-- Privacy Policy Modal -->
    <div id="privacy-modal" class="modal-overlay-bg-p8r">
        <div class="modal-content-box-q4s">
            <span class="modal-close-btn-w9t" onclick="closeModal('privacy')">&times;</span>
            <h2>Privacy Policy</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Information We Collect</h3>
            <p>VizoraHub Bagels respects your privacy and is committed to protecting your personal information. We collect information you provide directly to us, such as when you visit our bakery, contact us, or participate in our community programs.</p>
            
            <h3>How We Use Information</h3>
            <p>We use the information we collect to provide and improve our services, communicate with customers about our products and community initiatives, and ensure the best possible bakery experience for everyone who visits VizoraHub Bagels.</p>
            
            <h3>Information Sharing</h3>
            <p>We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except as described in this policy or as required by law. We may share information with trusted partners who assist us in operating our bakery and serving our customers.</p>
            
            <h3>Data Security</h3>
            <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. However, no method of transmission over the internet or electronic storage is completely secure.</p>
            
            <h3>Contact Us</h3>
            <p>If you have questions about this Privacy Policy, please contact us at (951) 555-7842 or visit us at 847 Maple Street, Riverside, CA 92503.</p>
        </div>
    </div>

    <!-- Terms of Service Modal -->
    <div id="terms-modal" class="modal-overlay-bg-p8r">
        <div class="modal-content-box-q4s">
            <span class="modal-close-btn-w9t" onclick="closeModal('terms')">&times;</span>
            <h2>Terms of Service</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Acceptance of Terms</h3>
            <p>By visiting VizoraHub Bagels or using our services, you agree to be bound by these Terms of Service and all applicable laws and regulations. If you do not agree with any of these terms, you are prohibited from using our services.</p>
            
            <h3>Products and Services</h3>
            <p>VizoraHub Bagels provides fresh baked goods and related services. We reserve the right to modify our offerings, hours of operation, and policies at any time without prior notice. All products are subject to availability.</p>
            
            <h3>Customer Responsibilities</h3>
            <p>Customers are expected to treat our staff and other patrons with respect and courtesy. We reserve the right to refuse service to anyone who behaves inappropriately or violates our community standards.</p>
            
            <h3>Limitation of Liability</h3>
            <p>VizoraHub Bagels shall not be liable for any indirect, incidental, special, or consequential damages arising from the use of our products or services. Our liability is limited to the purchase price of the products involved.</p>
            
            <h3>Governing Law</h3>
            <p>These terms are governed by the laws of the State of California. Any disputes will be resolved in the courts of Riverside County, California.</p>
            
            <h3>Contact Information</h3>
            <p>For questions regarding these Terms of Service, contact us at (951) 555-7842 or visit our bakery at 847 Maple Street, Riverside, CA 92503.</p>
        </div>
    </div>

    <script>
        function showModal(type) {
            document.getElementById(type + '-modal').style.display = 'block';
        }

        function closeModal(type) {
            document.getElementById(type + '-modal').style.display = 'none';
        }

        window.onclick = function(event) {
            if (event.target.classList.contains('modal-overlay-bg-p8r')) {
                event.target.style.display = 'none';
            }
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add scroll effect to navigation
        window.addEventListener('scroll', function() {
            const header = document.querySelector('.header-nav-section-k9m');
            if (window.scrollY > 100) {
                header.style.background = 'rgba(139, 69, 19, 0.95)';
            } else {
                header.style.background = '#8b4513';
            }
        });
    </script>
</body>
</html>
