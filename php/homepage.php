<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="http://localhost/crowdfunding/css/homepgstyle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Audiowide&effect=3d">
</head>
<body>
<?php
// Database connection parameters
$host = "localhost";
$port = "5432";
$dbname = "crowdfunding_db";
$user = "postgres";
$password = "venda";

// Connect to PostgreSQL database
$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$conn) {
    die("Connection failed: " . pg_last_error());
}

$query = "SELECT campaign.*, (camp_end_date - CURRENT_DATE) AS remaining_days, 
    (COALESCE(SUM(donation.donation_amount), 0) / campaign.fundtarget) * 100 AS progress
    FROM campaign
    LEFT JOIN donation ON campaign.campaign_id = donation.campaign_id
    WHERE campaign_status = 'Active'
    GROUP BY campaign.campaign_id
    ORDER BY campaign.campaign_id DESC 
    LIMIT 3";
$result = pg_query($conn, $query);

$campaigns = [];
if ($result && pg_num_rows($result) > 0) {
    while ($row = pg_fetch_assoc($result)) {
        $campaigns[] = $row;
    }
}
// Include the cleanup function in your page
include __DIR__ . '/autodlt.php';

// Check if any active campaigns have reached their target and update their status to 'Completed'
$update_query = "
    UPDATE campaign
    SET campaign_status = 'Complete'
    WHERE campaign_status = 'Active'
    AND campaign_id IN (
        SELECT c.campaign_id
        FROM campaign c
        LEFT JOIN donation d ON c.campaign_id = d.campaign_id
        GROUP BY c.campaign_id, c.fundtarget
        HAVING COALESCE(SUM(d.donation_amount), 0) >= c.fundtarget
    )
";

$update_result = pg_query($conn, $update_query);

if (!$update_result) {
    die("Error in update query: " . pg_last_error());
}

?>

<nav class="navbar">
    <div class="logo">
        <a href="http://localhost/crowdfunding/php/homepage.php"><img src="http://localhost/crowdfunding/images/logo.png" alt="Logo"></a>
    </div>
    <span class="navbar-title"><a href="http://localhost/crowdfunding/php/homepage.php">Fundify</a></span>
    <ul class="nav-links">
        <li><a href="http://localhost/crowdfunding/php/homepage.php">Home</a></li>
        <li><a href="http://localhost/crowdfunding/php/regiform.php">Register</a></li>
        <li><a href="http://localhost/crowdfunding/php/logfrm.php">Login</a></li>
        <li><a href="http://localhost/crowdfunding/php/donateview.php">Campaigns</a></li>
        <li><a href="http://localhost/crowdfunding/html/categoriesdt.html">Categories</a></li>
        <li><a href="#contact">Contact</a></li>
        <div>&nbsp;</div>
    </ul>
</nav>
<section class="slider">
    <div class="slides">
        <div class="slide"><img src="http://localhost/crowdfunding/images/slide1.png" alt="Image 1"></div>
        <div class="slide"><img src="http://localhost/crowdfunding/images/slide2.png" alt="Image 2"></div>
        <div class="slide"><img src="http://localhost/crowdfunding/images/slide3.png" alt="Image 3"></div>
    </div>
    <div class="controls">
        <div class="prev"><i class="fas fa-chevron-left"></i></div>
        <div class="next"><i class="fas fa-chevron-right"></i></div>
    </div>
</section>
<div>&nbsp;</div>
<script src="http://localhost/crowdfunding/javascript/script.js"></script>
<div class="two-columns">
    <div class="column">
        <h3>Crowdfunding</h3>
        <p>Crowdfunding is a method of raising capital through the collective effort of a large number of individuals, typically via the internet. This approach taps into the collective resources of a community or network to fund a project or venture, often through platforms such as Kickstarter, Indiegogo, or GoFundMe. Crowdfunding can be used for a variety of purposes, including launching new products, funding creative projects, supporting charitable causes, or backing business startups.</p>
    </div>
    <div class="column">
        <img src="http://localhost/crowdfunding/images/crowdfun.jpg" alt="Image 4">
    </div>
</div>
<div class="three-columns">
    <div class="column">
        <img src="http://localhost/crowdfunding/images/donation.jpg" alt="Image 1">
        <h3>Donation-Based Crowdfunding</h3>
        <p>Contributors donate money to support a cause or project without expecting anything in return. Examples include charitable fundraising and disaster relief.</p>
    </div>
    <div class="column">
        <img src="http://localhost/crowdfunding/images/reward.jpg" alt="Image 2">
        <h3>Reward-Based Crowdfunding</h3>
        <p>Backers receive a reward in return for their contributions, often in the form of a product or service related to the project. This is common in creative projects and product launches.</p>
    </div>
    <div class="column">
        <img src="http://localhost/crowdfunding/images/equity.jpg" alt="Image 3">
        <h3>Equity-Based Crowdfunding</h3>
        <p>Investors provide capital in exchange for equity or shares in the business. This approach is regulated and often used by startups seeking investment.</p>
    </div>
</div>
<div class="latest-campaigns">
        <h2>Latest Campaigns</h2>
        <p>Discover the most recent and impactful marketing campaigns from leading brands around the world.</p>
</div>
<div class="additional-block">
    <div class="four-columns">
        <?php if (!empty($campaigns)): ?>
            <?php foreach ($campaigns as $index => $campaign): ?>
                <div class="column">
                    <?php if (!empty($campaign['image_videos'])): ?>
                        <img src="data:image/jpeg;base64,<?php echo base64_encode(pg_unescape_bytea($campaign['image_videos'])); ?>" alt="Campaign Image" width="100">
                    <?php endif; ?>
                    <h3><?php echo htmlspecialchars($campaign['title']); ?></h3>
                    <p>Description: <?php echo htmlspecialchars($campaign['description']); ?></p>
                    <p>Start Date: <?php echo htmlspecialchars($campaign['camp_start_date']); ?></p>
                    <p>Remaining Days: <?php echo htmlspecialchars($campaign['remaining_days']); ?> days</p>
                    <p>Amount to Raise: <?php echo htmlspecialchars($campaign['fundtarget']); ?></p>
                    <div class="progress-container">
                        <div class="progress-bar" style="width: <?php echo htmlspecialchars($campaign['progress']); ?>%;"></div>
                        <span>Progress: <?php echo htmlspecialchars(number_format($campaign['progress'], 2)); ?>%</span>
                    </div>
                </div>
                <?php if (($index + 1) % 3 == 0 && $index < count($campaigns) - 1): ?>
                    </div><div class="four-columns">
                <?php endif; ?>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No Active campaigns available.</p>
        <?php endif; ?>
    </div>
</div>
<script>
    // Smooth scrolling function
    function scrollToContact() {
        const contactSection = document.getElementById('contact');
        window.scrollTo({
            top: contactSection.offsetTop,
            behavior: 'smooth'
        });
    }

    // Add event listener to Contact link
    const contactLink = document.querySelector('.nav-links li a[href="#contact"]');
    contactLink.addEventListener('click', function(e) {
        e.preventDefault();
        scrollToContact(); 
    });
</script>
<footer id="contact">
    <div class="footer-column">
        <div class="footer-content">
        <div class="contact-info">
            <h3>Contact Us</h3>
            <p>Address: Pulamon junction, Kollam, Kerala, India</p>
            <p>Email: <a href="mailto:fundraiserfundify@gmail.com">fundraiserfundify@gmail.com</a></p>
            <p>Phone: +91 12345 67890</p>
        </div>
        </div>
    </div>
    <div class="footer-column">
        <div class="footer-links">
            <h3>Menu</h3>
            <a href="http://localhost/crowdfunding/html/homepage.html">Home</a>
            <a href="http://localhost/crowdfunding/php/regiform.php">Register</a>
            <a href="http://localhost/crowdfunding/php/logfrm.php">Login</a>
            <a href="http://localhost/crowdfunding/php/donateview.php">Campaigns</a>
            <a href="http://localhost/crowdfunding/html/categoriesdt.html">Categories</a>
            <a href="http://localhost/crowdfunding/html/contact.html">Contact</a>
        </div>
    </div>
    <div class="footer-column">
        <div class="footer-links">
            <h3>Useful Links</h3>
            <a href="privacy.html">Privacy Policy</a>
            <a href="terms.html">Terms of Service</a>
            <a href="faq.html">FAQ</a>
            <a href="support.html">Support</a>
        </div>
    </div>
</footer>
</body>
</html>
