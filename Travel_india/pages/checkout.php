<?php
// Include global header
include '../components/header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='".BASE_URL."auth/login.php?msg=please_login';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
$booking_id = isset($_GET['booking_id']) ? (int)$_GET['booking_id'] : 0;

// Fetch booking & tour details
$sql = "SELECT b.*, t.location, t.image_url, t.duration, t.price as tour_price
        FROM bookings b
        JOIN tours t ON b.tour_id = t.id
        WHERE b.id = $booking_id AND b.user_id = $user_id AND b.payment_status = 'Pending'";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "<div class='container' style='padding: 100px 0; text-align: center;'>
            <h3 style='color: var(--brand-blue); font-weight: 800; margin-bottom: 1rem;'>Invalid Booking</h3>
            <p style='color: var(--text-gray); margin-bottom: 2rem;'>The booking could not be found or has already been paid for.</p>
            <a href='bookings.php' class='btn btn-primary'>View Your Bookings</a>
          </div>";
    include '../components/footer.php';
    exit();
}

$booking = mysqli_fetch_assoc($result);
$images_list = explode(',', $booking['image_url']);
$primary_img = !empty($images_list[0]) ? trim($images_list[0]) : 'default.jpg';

// Calculate tax and totals
$base_amount = $booking['total_price'];
$gst_rate = 0.18; // 18% GST in India
$gst_amount = $base_amount * $gst_rate;
$final_total = $base_amount + $gst_amount;
?>

<!-- 1. Checkout Section -->
<section style="padding: 80px 0; background: #f8f9fa; min-height: 90vh;">
    <div class="container">
        <div class="reveal-up" style="margin-bottom: 3rem; text-align: center;">
            <h2 style="font-size: 2.5rem; font-weight: 900; color: var(--brand-blue); text-transform: uppercase; margin-bottom: 0.5rem;">Secure Checkout</h2>
            <p style="color: var(--text-gray); font-size: 1rem;">Complete your payment to finalize your tour booking.</p>
            <div style="width: 50px; height: 3px; background: var(--brand-orange); margin: 15px auto 0; border-radius: 5px;"></div>
        </div>

        <div class="grid grid-md-3 gap-8">
            <!-- Left: Payment Methods Selection -->
            <div class="reveal-left" style="grid-column: span 2;">
                <div style="background: white; border-radius: 16px; padding: 2.5rem; box-shadow: 0 10px 30px rgba(0,0,0,0.03); border: 1px solid #eee; margin-bottom: 2rem;">
                    <h3 style="font-size: 1.3rem; font-weight: 800; color: var(--brand-blue); margin-bottom: 2rem; border-bottom: 1px solid #f0f0f0; padding-bottom: 1rem;"><i class="fas fa-wallet text-brand-orange" style="margin-right: 10px;"></i> Select Payment Method</h3>
                    
                    <!-- Tabs Header -->
                    <div style="display: flex; gap: 1rem; margin-bottom: 2.5rem; border-bottom: 1px solid #f0f0f0; padding-bottom: 1rem;">
                        <button type="button" class="pay-tab active" onclick="switchPayTab('card')" style="flex: 1; display: flex; flex-direction: column; align-items: center; gap: 8px; padding: 12px; background: none; border: none; font-weight: 700; color: var(--brand-blue); cursor: pointer; transition: 0.3s; border-radius: 8px;">
                            <i class="far fa-credit-card" style="font-size: 1.5rem;"></i>
                            <span>Card Payment</span>
                        </button>
                        <button type="button" class="pay-tab" onclick="switchPayTab('upi')" style="flex: 1; display: flex; flex-direction: column; align-items: center; gap: 8px; padding: 12px; background: none; border: none; font-weight: 700; color: var(--text-gray); cursor: pointer; transition: 0.3s; border-radius: 8px;">
                            <i class="fas fa-mobile-alt" style="font-size: 1.5rem;"></i>
                            <span>UPI (GPay / PhonePe)</span>
                        </button>
                        <button type="button" class="pay-tab" onclick="switchPayTab('netbank')" style="flex: 1; display: flex; flex-direction: column; align-items: center; gap: 8px; padding: 12px; background: none; border: none; font-weight: 700; color: var(--text-gray); cursor: pointer; transition: 0.3s; border-radius: 8px;">
                            <i class="fas fa-university" style="font-size: 1.5rem;"></i>
                            <span>Net Banking</span>
                        </button>
                    </div>

                    <!-- Payment Form -->
                    <form id="paymentForm" action="../actions/payment_process.php" method="POST" onsubmit="return validatePayment()">
                        <input type="hidden" name="booking_id" value="<?php echo $booking_id; ?>">
                        <input type="hidden" name="payment_method" id="selectedMethod" value="Card">
                        <input type="hidden" name="final_amount" value="<?php echo $final_total; ?>">

                        <!-- Tab 1: Card Form -->
                        <div id="card_section" class="pay-tab-content active">
                            <!-- Card Preview Visual -->
                            <div style="background: linear-gradient(135deg, var(--brand-blue) 0%, #003060 100%); width: 100%; max-width: 380px; height: 200px; border-radius: 16px; padding: 1.5rem; color: white; position: relative; box-shadow: 0 10px 25px rgba(0,29,61,0.25); margin: 0 auto 2.5rem; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between;">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="font-size: 0.8rem; letter-spacing: 2px; font-weight: 700; opacity: 0.8;">SECURE DEBIT / CREDIT CARD</span>
                                    <i class="fab fa-cc-visa" style="font-size: 2.2rem;"></i>
                                </div>
                                <div style="background: rgba(255,255,255,0.1); width: 50px; height: 35px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.2);"></div>
                                <div id="visual_card_number" style="font-size: 1.3rem; letter-spacing: 4px; font-family: monospace; font-weight: 600; text-align: center; margin: 10px 0;">•••• •••• •••• ••••</div>
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <div style="font-size: 0.55rem; opacity: 0.6; text-transform: uppercase;">Card Holder</div>
                                        <div id="visual_card_name" style="font-size: 0.85rem; font-weight: 700; text-transform: uppercase; max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">Your Name</div>
                                    </div>
                                    <div style="text-align: right;">
                                        <div style="font-size: 0.55rem; opacity: 0.6; text-transform: uppercase;">Expires</div>
                                        <div id="visual_card_expiry" style="font-size: 0.85rem; font-weight: 700;">MM/YY</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Form Controls -->
                            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                                <div style="display: flex; flex-direction: column; gap: 8px;">
                                    <label style="font-size: 0.85rem; font-weight: 700; color: var(--brand-blue);">Cardholder Name</label>
                                    <input type="text" name="card_name" id="card_name" oninput="updateCardVisuals()" placeholder="John Doe" style="width: 100%; padding: 0.9rem; border-radius: 8px; border: 1px solid #ddd; outline: none; font-size: 0.95rem; font-weight: 600; color: var(--brand-blue); transition: 0.3s;">
                                </div>
                                <div style="display: flex; flex-direction: column; gap: 8px;">
                                    <label style="font-size: 0.85rem; font-weight: 700; color: var(--brand-blue);">Card Number</label>
                                    <input type="text" name="card_number" id="card_number" oninput="updateCardVisuals(); formatCardNumber(this);" maxlength="19" placeholder="4000 0000 0000 0000" style="width: 100%; padding: 0.9rem; border-radius: 8px; border: 1px solid #ddd; outline: none; font-size: 0.95rem; font-weight: 600; color: var(--brand-blue); transition: 0.3s;">
                                </div>
                                <div class="grid grid-md-2 gap-6">
                                    <div style="display: flex; flex-direction: column; gap: 8px;">
                                        <label style="font-size: 0.85rem; font-weight: 700; color: var(--brand-blue);">Expiry Date</label>
                                        <input type="text" name="card_expiry" id="card_expiry" oninput="updateCardVisuals(); formatCardExpiry(this);" maxlength="5" placeholder="MM/YY" style="width: 100%; padding: 0.9rem; border-radius: 8px; border: 1px solid #ddd; outline: none; font-size: 0.95rem; font-weight: 600; color: var(--brand-blue); transition: 0.3s; text-align: center;">
                                    </div>
                                    <div style="display: flex; flex-direction: column; gap: 8px;">
                                        <label style="font-size: 0.85rem; font-weight: 700; color: var(--brand-blue);">CVV</label>
                                        <input type="password" name="card_cvv" id="card_cvv" maxlength="3" placeholder="•••" style="width: 100%; padding: 0.9rem; border-radius: 8px; border: 1px solid #ddd; outline: none; font-size: 0.95rem; font-weight: 600; color: var(--brand-blue); transition: 0.3s; text-align: center;">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tab 2: UPI Form -->
                        <div id="upi_section" class="pay-tab-content">
                            <div style="text-align: center; margin-bottom: 2rem; padding: 1.5rem; background: #f0fff4; border-radius: 12px; border: 1px solid #c6f6d5; display: flex; align-items: center; gap: 15px; color: #22543d;">
                                <i class="fas fa-shield-alt" style="font-size: 1.5rem; color: #38a169;"></i>
                                <span style="font-size: 0.85rem; font-weight: 700; text-align: left;">Instant UPI Transfer. Enter your Virtual Payment Address (VPA) to receive a secure payment request.</span>
                            </div>
                            
                            <div style="display: flex; flex-direction: column; gap: 8px;">
                                <label style="font-size: 0.85rem; font-weight: 700; color: var(--brand-blue);">UPI ID (VPA)</label>
                                <input type="text" name="upi_id" id="upi_id" placeholder="username@upi" style="width: 100%; padding: 0.9rem; border-radius: 8px; border: 1px solid #ddd; outline: none; font-size: 0.95rem; font-weight: 600; color: var(--brand-blue); transition: 0.3s;">
                                <small style="color: var(--text-gray); font-size: 0.75rem;">Supported VPAs: @upi, @okaxis, @okhdfc, @okicici, @paytm, etc.</small>
                            </div>
                        </div>

                        <!-- Tab 3: Net Banking Form -->
                        <div id="netbank_section" class="pay-tab-content">
                            <label style="font-size: 0.85rem; font-weight: 700; color: var(--brand-blue); display: block; margin-bottom: 12px;">Select Your Bank</label>
                            <div class="grid grid-md-2 gap-4" style="margin-bottom: 1.5rem;">
                                <label class="bank-selector-card">
                                    <input type="radio" name="bank_name" value="SBI" checked>
                                    <div class="bank-box">
                                        <i class="fas fa-university" style="color: #0088cc;"></i>
                                        <span>State Bank of India</span>
                                    </div>
                                </label>
                                <label class="bank-selector-card">
                                    <input type="radio" name="bank_name" value="HDFC">
                                    <div class="bank-box">
                                        <i class="fas fa-university" style="color: #1e3a8a;"></i>
                                        <span>HDFC Bank</span>
                                    </div>
                                </label>
                                <label class="bank-selector-card">
                                    <input type="radio" name="bank_name" value="ICICI">
                                    <div class="bank-box">
                                        <i class="fas fa-university" style="color: #e28743;"></i>
                                        <span>ICICI Bank</span>
                                    </div>
                                </label>
                                <label class="bank-selector-card">
                                    <input type="radio" name="bank_name" value="AXIS">
                                    <div class="bank-box">
                                        <i class="fas fa-university" style="color: #9f1239;"></i>
                                        <span>Axis Bank</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Testing Sandbox Sandbox Alert -->
                        <div style="margin-top: 3rem; padding: 1.5rem; background: #ebf8ff; border-radius: 12px; border: 1px solid #bee3f8; display: flex; flex-direction: column; gap: 8px;">
                            <div style="display: flex; align-items: center; gap: 10px; color: #2b6cb0; font-weight: 800; font-size: 0.9rem;">
                                <i class="fas fa-info-circle"></i>
                                <span>Sandbox Simulation Controls</span>
                            </div>
                            <p style="font-size: 0.75rem; color: #4a5568; line-height: 1.5; margin: 0;">
                                You are in a secure testing sandbox environment. Real bank accounts will not be charged. Use these card numbers to test scenarios:
                            </p>
                            <ul style="font-size: 0.75rem; color: #4a5568; margin: 5px 0 0 15px; padding: 0;">
                                <li><strong>Success Simulation:</strong> Enter card number <code style="background: #e2e8f0; padding: 2px 6px; border-radius: 4px; font-family: monospace;">4000 0000 0000 0000</code></li>
                                <li><strong>Failure Simulation:</strong> Enter card number <code style="background: #e2e8f0; padding: 2px 6px; border-radius: 4px; font-family: monospace;">4000 0000 0000 9999</code></li>
                            </ul>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 2.5rem; padding: 1.2rem; font-size: 1rem; border-radius: 8px; font-weight: 800; display: flex; justify-content: center; align-items: center; gap: 10px; box-shadow: 0 4px 15px rgba(255, 107, 0, 0.4);">
                            <i class="fas fa-lock"></i>
                            <span>Pay Securely ₹<?php echo number_format($final_total, 2); ?></span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right: Booking & Pricing Invoice Card -->
            <div class="reveal-right">
                <div style="background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.03); border: 1px solid #eee; position: sticky; top: 100px;">
                    <div style="height: 180px; overflow: hidden; position: relative;">
                        <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $primary_img; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        <div style="position: absolute; top: 1rem; right: 1rem; background: var(--brand-orange); color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.65rem; font-weight: 800; text-transform: uppercase;">Pending</div>
                    </div>
                    
                    <div style="padding: 2rem;">
                        <h4 style="font-size: 1.3rem; font-weight: 800; color: var(--brand-blue); margin-bottom: 0.5rem;"><?php echo htmlspecialchars($booking['location']); ?> Discovery</h4>
                        <div style="display: flex; gap: 12px; font-size: 0.75rem; color: var(--text-gray); margin-bottom: 1.5rem;">
                            <span><i class="far fa-clock text-brand-orange"></i> <?php echo htmlspecialchars($booking['duration']); ?></span>
                            <span><i class="fas fa-users text-brand-orange"></i> <?php echo htmlspecialchars($booking['travelers']); ?> Adults</span>
                        </div>

                        <!-- Date Summary -->
                        <div style="background: #f8f9fa; border-radius: 8px; padding: 1rem; display: flex; justify-content: space-between; align-items: center; font-size: 0.8rem; margin-bottom: 2rem; border: 1px solid #eee;">
                            <span style="color: var(--text-gray); font-weight: 600;"><i class="far fa-calendar-alt text-brand-orange" style="margin-right: 6px;"></i> Departure Date</span>
                            <span style="font-weight: 800; color: var(--brand-blue);"><?php echo date('d M, Y', strtotime($booking['travel_date'])); ?></span>
                        </div>

                        <!-- Invoice Table -->
                        <h5 style="font-size: 0.85rem; font-weight: 800; color: var(--brand-blue); margin-bottom: 1rem; text-transform: uppercase; letter-spacing: 1px;">Pricing Invoice</h5>
                        <div style="display: flex; flex-direction: column; gap: 12px; border-bottom: 1px solid #f0f0f0; padding-bottom: 1.5rem; margin-bottom: 1.5rem;">
                            <div style="display: flex; justify-content: space-between; font-size: 0.85rem; color: var(--text-gray);">
                                <span>Tour Price (per person)</span>
                                <span>₹<?php echo number_format($booking['tour_price'], 2); ?></span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 0.85rem; color: var(--text-gray);">
                                <span>Subtotal (x<?php echo $booking['travelers']; ?>)</span>
                                <span style="font-weight: 700; color: var(--brand-blue);">₹<?php echo number_format($base_amount, 2); ?></span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 0.85rem; color: var(--text-gray);">
                                <span>Tax / GST (18%)</span>
                                <span>₹<?php echo number_format($gst_amount, 2); ?></span>
                            </div>
                        </div>

                        <!-- Final Amount -->
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 0.95rem; font-weight: 800; color: var(--brand-blue);">Total Due</span>
                            <span style="font-size: 1.4rem; font-weight: 900; color: var(--brand-orange);">₹<?php echo number_format($final_total, 2); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tab Toggling & Validations CSS/JS -->
<style>
.pay-tab-content {
    display: none;
}
.pay-tab-content.active {
    display: block;
}
.pay-tab.active {
    border-bottom: 3px solid var(--brand-orange) !important;
    color: var(--brand-orange) !important;
}
.bank-selector-card {
    cursor: pointer;
}
.bank-selector-card input {
    display: none;
}
.bank-box {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 1rem;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 0.85rem;
    font-weight: 700;
    color: var(--brand-blue);
    transition: 0.3s;
}
.bank-selector-card input:checked + .bank-box {
    border-color: var(--brand-orange);
    background: rgba(255, 107, 0, 0.03);
    box-shadow: 0 4px 15px rgba(255, 107, 0, 0.1);
}
</style>

<script>
function switchPayTab(tabId) {
    // Tweak tabs header styling
    document.querySelectorAll('.pay-tab').forEach(btn => btn.classList.remove('active'));
    document.querySelectorAll('.pay-tab-content').forEach(section => section.classList.remove('active'));
    
    // Activate clicked tab
    if (tabId === 'card') {
        document.querySelectorAll('.pay-tab')[0].classList.add('active');
        document.getElementById('card_section').classList.add('active');
        document.getElementById('selectedMethod').value = 'Card';
    } else if (tabId === 'upi') {
        document.querySelectorAll('.pay-tab')[1].classList.add('active');
        document.getElementById('upi_section').classList.add('active');
        document.getElementById('selectedMethod').value = 'UPI';
    } else if (tabId === 'netbank') {
        document.querySelectorAll('.pay-tab')[2].classList.add('active');
        document.getElementById('netbank_section').classList.add('active');
        document.getElementById('selectedMethod').value = 'Net Banking';
    }
}

// Visual Card Updating
function updateCardVisuals() {
    const cardName = document.getElementById('card_name').value.trim();
    const cardNo = document.getElementById('card_number').value.trim();
    const cardExpiry = document.getElementById('card_expiry').value.trim();

    document.getElementById('visual_card_name').innerText = cardName ? cardName : 'Your Name';
    document.getElementById('visual_card_number').innerText = cardNo ? cardNo : '•••• •••• •••• ••••';
    document.getElementById('visual_card_expiry').innerText = cardExpiry ? cardExpiry : 'MM/YY';
}

function formatCardNumber(input) {
    let value = input.value.replace(/\D/g, '');
    let formatted = '';
    for (let i = 0; i < value.length; i++) {
        if (i > 0 && i % 4 === 0) {
            formatted += ' ';
        }
        formatted += value[i];
    }
    input.value = formatted;
}

function formatCardExpiry(input) {
    let value = input.value.replace(/\D/g, '');
    if (value.length > 2) {
        input.value = value.substring(0,2) + '/' + value.substring(2,4);
    } else {
        input.value = value;
    }
}

// Payment Validation Logic
function validatePayment() {
    const method = document.getElementById('selectedMethod').value;
    
    if (method === 'Card') {
        const name = document.getElementById('card_name').value.trim();
        const number = document.getElementById('card_number').value.replace(/\s/g, '');
        const expiry = document.getElementById('card_expiry').value.trim();
        const cvv = document.getElementById('card_cvv').value.trim();

        if (name === "") {
            alert("Please enter the cardholder's name.");
            return false;
        }
        
        if (number.length !== 16 || isNaN(number)) {
            alert("Card Number must be exactly 16 digits.");
            return false;
        }

        // Validate expiry MM/YY format
        const expiryRegex = /^(0[1-9]|1[0-2])\/?([0-9]{2})$/;
        if (!expiryRegex.test(expiry)) {
            alert("Expiry Date must be in MM/YY format.");
            return false;
        }

        // Validate expiry has not passed
        const parts = expiry.split('/');
        const expMonth = parseInt(parts[0], 10);
        const expYear = parseInt("20" + parts[1], 10);
        const currentDate = new Date();
        const currentMonth = currentDate.getMonth() + 1; // getMonth is 0-indexed
        const currentYear = currentDate.getFullYear();

        if (expYear < currentYear || (expYear === currentYear && expMonth < currentMonth)) {
            alert("The card has expired. Please use a valid card.");
            return false;
        }

        if (cvv.length !== 3 || isNaN(cvv)) {
            alert("CVV must be exactly 3 digits.");
            return false;
        }
    } 
    else if (method === 'UPI') {
        const upiId = document.getElementById('upi_id').value.trim();
        const upiRegex = /^[a-zA-Z0-9.\-_]{2,256}@[a-zA-Z]{2,64}$/;
        if (!upiRegex.test(upiId)) {
            alert("Please enter a valid UPI ID (e.g. name@upi).");
            return false;
        }
    }
    
    return true;
}
</script>

<?php include '../components/footer.php'; ?>
