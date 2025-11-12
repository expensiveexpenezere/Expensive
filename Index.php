<?php
session_start();
// Database configuration
$host = 'localhost';
$dbname = 'adventure_trips';
$username = 'root';
$password = '';

// Create connection with graceful error handling when DB doesn't exist yet
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($host, $username, $password, $dbname);
} catch (mysqli_sql_exception $e) {
    // Friendly HTML output to avoid a PHP fatal exception dump
    http_response_code(500);
    echo '<!doctype html><html><head><meta charset="utf-8"><title>Database setup required</title></head><body style="font-family:Segoe UI,Helvetica,Arial,sans-serif;padding:2rem;">';
    echo '<h2 style="color:#c0392b;">Database not found or connection failed</h2>';
    echo '<p>PHP could not connect to the <code>adventure_trips</code> database.</p>';
    echo '<p>Quick fixes:</p><ol>';
    echo '<li>Make sure MySQL is running in XAMPP.</li>';
    echo '<li>Run the setup script: <a href="setup_db.php">setup_db.php</a> (opens in your browser) to create the database and table automatically.</li>';
    echo '<li>If your MySQL user has a password, update the credentials in <code>Index.php</code> and <code>setup_db.php</code>.</li>';
    echo '</ol>';
    echo '<p>If you prefer to use phpMyAdmin, import <code>init_db.sql</code> located in the project folder.</p>';
    echo '<p style="margin-top:1rem;color:#666;font-size:0.9rem;">Error code: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES) . '</p>';
    echo '</body></html>';
    exit;
}

// Process form submission
$message = '';
$messageType = '';

// Detect AJAX requests (fetch will set this header)
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input
    $firstName = trim($_POST['firstName'] ?? '');
    $lastName = trim($_POST['lastName'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $travelers = intval($_POST['travelers'] ?? 0);
    $travelDates = trim($_POST['travelDates'] ?? '');
    $accommodation = $_POST['accommodation'] ?? 'standard';
    $specialRequests = trim($_POST['specialRequests'] ?? '');
    $terms = isset($_POST['terms']) ? 1 : 0;

    // Validation
    $errors = [];

    if (empty($firstName)) $errors[] = "First name is required";
    if (empty($lastName)) $errors[] = "Last name is required";
    if (empty($phone)) $errors[] = "Phone number is required";
    if (empty($email)) $errors[] = "Email is required";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";
    if ($travelers < 1) $errors[] = "Number of travelers must be at least 1";
    if (empty($travelDates)) $errors[] = "Travel dates are required";
    if (!$terms) $errors[] = "You must agree to the terms and conditions";

    if (empty($errors)) {
        // Prepare and bind
        $stmt = $conn->prepare("INSERT INTO bookings (first_name, last_name, phone, email, travelers, travel_dates, accommodation, special_requests, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        if ($stmt) {
            $stmt->bind_param("sssissss", $firstName, $lastName, $phone, $email, $travelers, $travelDates, $accommodation, $specialRequests);

            if ($stmt->execute()) {
                $message = "Thank you, $firstName! Your booking request has been received. Our Paris specialist will contact you within 2 hours with a personalized itinerary and confirmation details.";
                $messageType = "success";

                // Send email notification (in production, use proper email service)
                $to = "paris@adventuretrips.com";
                $subject = "New Paris Booking Request";
                $emailBody = "New booking request:\n\n";
                $emailBody .= "Name: $firstName $lastName\n";
                $emailBody .= "Email: $email\n";
                $emailBody .= "Phone: $phone\n";
                $emailBody .= "Travelers: $travelers\n";
                $emailBody .= "Dates: $travelDates\n";
                $emailBody .= "Accommodation: $accommodation\n";
                $emailBody .= "Special Requests: $specialRequests\n";

                // mail($to, $subject, $emailBody); // Uncomment in production

                if ($isAjax) {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => true, 'message' => $message]);
                    $stmt->close();
                    $conn->close();
                    exit;
                } else {
                    // Use Post/Redirect/Get to avoid resubmission on refresh
                    $_SESSION['flash_message'] = $message;
                    $_SESSION['flash_type'] = "success";

                    // Redirect to GET so page refresh won't re-submit the form
                    header('Location: Index.php');
                    $stmt->close();
                    $conn->close();
                    exit;
                }
            } else {
                $message = "We're sorry, there was an error processing your request. Please try again later.";
                $messageType = "error";
            }
            $stmt->close();
        } else {
            $message = "Server error: failed to prepare statement.";
            $messageType = "error";
        }
    } else {
        $message = "Please correct the following errors:<br>" . implode("<br>", $errors);
        $messageType = "error";
    }
}

$conn->close();

// If this was an AJAX POST and we have an error message, return JSON
if ($isAjax && $_SERVER['REQUEST_METHOD'] === 'POST' && !empty($message)) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => $message]);
    exit;
}
?>

<?php
// If we were redirected after a successful POST, move the flash into $message variables for rendering
if (session_status() === PHP_SESSION_ACTIVE) {
    if (!empty($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $messageType = $_SESSION['flash_type'] ?? 'success';
        // clear the flash so it doesn't show again on further refreshes
        unset($_SESSION['flash_message'], $_SESSION['flash_type']);
    }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trips To France - Explore the World</title>
    <link rel="stylesheet" href="Index.css" type="text/css">
</head>
<body>
    <header id="header">
        <h1>Trips To France </h1>
        <nav>
            <ul>
                <li><a href="#hero">Home</a></li>
                <li><a href="#featured-trip">Featured Trip</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#contact">Book Now</a></li>
            </ul>
        </nav>
    </header>

    <section id="hero">
        <div class="slider">
            <div class="slide active">
               
            </div>
            <div class="slide">
                
            </div>
            <div class="slide">
                
              
                  
                </div>
            </div>
            <div class="slide">
               
                   
                </div>
            </div>
        </div>

        <button class="prev" onclick="changeSlide(-1)"><</button>
        <button class="next" onclick="changeSlide(1)">></button>
        
        <div class="slider-controls">
            <div class="slider-dot active" onclick="currentSlide(0)"></div>
            <div class="slider-dot" onclick="currentSlide(1)"></div>
            <div class="slider-dot" onclick="currentSlide(2)"></div>
            <div class="slider-dot" onclick="currentSlide(3)"></div>
        </div>
    </section>

    <section id="featured-trip">
        <h2>Featured Destination of the Month</h2>
        <div class="trip-container">
            <div class="trip-card">
                <div class="trip-badge">Limited Time Offer!</div>
                <img src="https://i.pinimg.com/736x/21/f5/52/21f5527cebf965d61871132e4ccfb75c.jpg" alt="Paris, France" class="trip-image">
                <div class="trip-content">
                    <div class="trip-location">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Paris, France</span>
                    </div>
                    <h3 class="trip-title">7-Day Paris Luxury Experience</h3>
                    <p class="trip-description">
                        Immerse yourself in the romance and elegance of Paris. This exclusive package includes 
                        5-star accommodations at a historic boutique hotel in the heart of Le Marais, private 
                        guided tours of the Louvre and Versailles, a Seine River dinner cruise, and VIP access 
                        to the Eiffel Tower. Enjoy gourmet dining at Michelin-starred restaurants and 
                        personalized shopping experiences with a local fashion expert.
                    </p>
                    
                    <div class="trip-highlights">
                        <div class="highlight-item">
                            <i class="fas fa-hotel"></i>
                            <div>5-Star Hotel</div>
                            <small>Historic boutique in Le Marais</small>
                        </div>
                        <div class="highlight-item">
                            <i class="fas fa-utensils"></i>
                            <div>Daily Breakfast & 3 Dinners</div>
                            <small>Including Michelin-starred</small>
                        </div>
                        <div class="highlight-item">
                            <i class="fas fa-ticket-alt"></i>
                            <div>VIP Access</div>
                            <small>Skip-the-line at all attractions</small>
                        </div>
                        <div class="highlight-item">
                            <i class="fas fa-car"></i>
                            <div>Private Transfers</div>
                            <small>Airport & all excursions</small>
                        </div>
                    </div>

                    <div class="trip-price">
                        <div>
                            <div class="price-original">$2,999</div>
                        </div>
                        <div>
                            <span class="price-current">$1,899</span>
                            <span class="price-per">per person</span>
                        </div>
                    </div>

                    <div class="trip-cta">
                        <button class="btn-primary" onclick="document.getElementById('contact').scrollIntoView({behavior: 'smooth'})">
                            Book Now
                        </button>
                        <button class="btn-secondary" onclick="alert('Detailed itinerary sent to your email!')">
                            Request Itinerary
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about">
        <h2>Why Choose Adventure Trips?</h2>
        <p>With over 15 years of experience creating unforgettable travel experiences, we specialize in crafting personalized journeys that go beyond ordinary vacations. Our team of local experts ensures authentic cultural immersion while maintaining the highest standards of comfort and safety.</p>
        <p>We believe travel should be transformative. That's why every itinerary is meticulously designed with unique experiences you won't find in guidebooks - from private after-hours museum tours to exclusive dining with local families.</p>
        <p>Join thousands of satisfied travelers who have discovered the world with us. Your extraordinary adventure begins here.</p>
    </section>

    <section id="contact">
        <h2>Book Your Paris Adventure</h2>
        <div class="contact-container">
          <form id="bookingForm" method="POST" action="Index.php" novalidate>
                <?php if (!empty($message)): ?>
                    <div class="form-message <?php echo $messageType === 'success' ? 'success' : 'error'; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="firstName">First Name <span class="required">*</span></label>
                        <input type="text" id="firstName" name="firstName" required placeholder="John">
                    </div>
                    <div class="form-group">
                        <label for="lastName">Last Name <span class="required">*</span></label>
                        <input type="text" id="lastName" name="lastName" required placeholder="Doe">
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number <span class="required">*</span></label>
                        <input type="tel" id="phone" name="phone" required placeholder="+1 (555) 123-4567">
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" required placeholder="john.doe@example.com">
                    </div>
                    <div class="form-group">
                        <label for="travelers">Number of Travelers <span class="required">*</span></label>
                        <select id="travelers" name="travelers" required>
                            <option value="">Select number</option>
                            <option value="1">1 Adult</option>
                            <option value="2">2 Adults</option>
                            <option value="3">3 Adults</option>
                            <option value="4">4 Adults</option>
                            <option value="5+">5+ Adults</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="travelDates">Preferred Travel Dates <span class="required">*</span></label>
                        <input type="text" id="travelDates" name="travelDates" required placeholder="e.g., June 15-22, 2026">
                    </div>
                    <div class="form-group full-width">
                        <label for="accommodation">Room Preference</label>
                        <select id="accommodation" name="accommodation">
                            <option value="">Standard Room (Included)</option>
                            <option value="deluxe">Deluxe Room (+$300)</option>
                            <option value="suite">Junior Suite (+$800)</option>
                            <option value="presidential">Presidential Suite (+$2,500)</option>
                        </select>
                    </div>
                    <div class="form-group full-width">
                        <label for="specialRequests">Special Requests or Dietary Needs</label>
                        <textarea id="specialRequests" name="specialRequests" rows="4" placeholder="Vegetarian meals, birthday celebration, accessibility requirements, etc."></textarea>
                    </div>
                    <div class="form-group full-width">
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" id="terms" name="terms" required style="margin-right: 0.5rem;">
                            I agree to the <a href="#" style="color: #007bff; text-decoration: underline;">Terms & Conditions</a> and <a href="#" style="color: #007bff; text-decoration: underline;">Privacy Policy</a> <span class="required">*</span>
                        </label>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit">Submit Booking Request</button>
                    <button type="button" class="reset-btn" onclick="document.getElementById('bookingForm').reset()">Clear Form</button>
                </div>
                
                <div id="successMessage" class="success-message">
                    Thank you for your booking request! Our Paris specialist will contact you within 2 hours with a personalized itinerary and confirmation details.
                </div>
            </form>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Adventure Trips. Creating extraordinary travel experiences since 2010.</p>
        <p>Contact us: +1 (800) 555-0199 | paris@adventuretrips.com</p>
        <div class="social-links">
            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
            <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
        </div>
    </footer>
       
    <!-- Server-driven modal for success messages -->
    <div id="serverModal" class="modal<?php echo (isset($message) && $messageType === 'success') ? ' open' : ''; ?>" aria-hidden="<?php echo (isset($message) && $messageType === 'success') ? 'false' : 'true'; ?>">
        <div class="modal-overlay" data-modal-close></div>
        <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
            <button class="modal-close" aria-label="Close">&times;</button>
            <div class="modal-body">
                <h3 id="modalTitle">Success</h3>
                <div class="modal-message"><?php echo isset($message) ? $message : ''; ?></div>
            </div>
        </div>
    </div>

    <script src="Index.js"></script>
</body>
</html>