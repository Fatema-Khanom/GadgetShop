<?php
require_once __DIR__ . '/../includes/db.php';
session_start();
$pageTitle = 'FAQ - GadgetShop';
include __DIR__ . '/../includes/header.php';
?>

<main class="container mt-4 mb-5">
  <div class="text-center mb-5">
    <h2>Frequently Asked Questions</h2>
    <p class="text-muted">Find answers to common questions about shopping with us</p>
  </div>

  <div class="row justify-content-center">
    <div class="col-md-10">
      <div class="accordion" id="faqAccordion">
        
        <div class="accordion-item mb-3 border-0 shadow-sm">
          <h2 class="accordion-header">
            <button class="accordion-button" type="button" data-mdb-toggle="collapse" data-mdb-target="#faq1">
              <i class="fas fa-shipping-fast me-2 text-primary"></i>
              What are the shipping options?
            </button>
          </h2>
          <div id="faq1" class="accordion-collapse collapse show" data-mdb-parent="#faqAccordion">
            <div class="accordion-body">
              We offer Standard Shipping (3-5 business days) and Express Shipping (1-2 business days). 
              Shipping costs are calculated at checkout based on your location and selected method.
            </div>
          </div>
        </div>

        <div class="accordion-item mb-3 border-0 shadow-sm">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#faq2">
              <i class="fas fa-undo me-2 text-primary"></i>
              What is your return policy?
            </button>
          </h2>
          <div id="faq2" class="accordion-collapse collapse" data-mdb-parent="#faqAccordion">
            <div class="accordion-body">
              We accept returns within 30 days of delivery. Products must be unused and in original packaging. 
              Contact our support team from your profile to initiate a return request.
            </div>
          </div>
        </div>

        <div class="accordion-item mb-3 border-0 shadow-sm">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#faq3">
              <i class="fas fa-credit-card me-2 text-primary"></i>
              What payment methods do you accept?
            </button>
          </h2>
          <div id="faq3" class="accordion-collapse collapse" data-mdb-parent="#faqAccordion">
            <div class="accordion-body">
              We accept payments via Razorpay (Credit/Debit cards, UPI, Net Banking), Stripe, and Cash on Delivery (COD). 
              All online payments are secured with industry-standard encryption.
            </div>
          </div>
        </div>

        <div class="accordion-item mb-3 border-0 shadow-sm">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#faq4">
              <i class="fas fa-shield-alt me-2 text-primary"></i>
              Are products covered by warranty?
            </button>
          </h2>
          <div id="faq4" class="accordion-collapse collapse" data-mdb-parent="#faqAccordion">
            <div class="accordion-body">
              Yes! All products come with manufacturer's warranty. Warranty period varies by product and is mentioned on the product detail page. 
              We also provide support for warranty claims through our platform.
            </div>
          </div>
        </div>

        <div class="accordion-item mb-3 border-0 shadow-sm">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#faq5">
              <i class="fas fa-box me-2 text-primary"></i>
              How can I track my order?
            </button>
          </h2>
          <div id="faq5" class="accordion-collapse collapse" data-mdb-parent="#faqAccordion">
            <div class="accordion-body">
              Once your order ships, you'll receive a tracking number via email. You can also view your order status 
              anytime by logging into your account and visiting the "My Orders" section in your profile.
            </div>
          </div>
        </div>

        <div class="accordion-item mb-3 border-0 shadow-sm">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#faq6">
              <i class="fas fa-headset me-2 text-primary"></i>
              How do I contact customer support?
            </button>
          </h2>
          <div id="faq6" class="accordion-collapse collapse" data-mdb-parent="#faqAccordion">
            <div class="accordion-body">
              You can reach us through the Contact page, email us at support@gadgetshop.com, or call us at +91-1234567890. 
              Our support team is available Monday-Saturday, 9 AM to 6 PM IST.
            </div>
          </div>
        </div>

      </div>

      <div class="card shadow-sm mt-5 p-4 text-center">
        <h5>Still have questions?</h5>
        <p class="text-muted">Can't find the answer you're looking for? Contact our support team.</p>
        <a href="/gadgetshop/contact.php" class="btn btn-primary">Contact Support</a>
      </div>
    </div>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
