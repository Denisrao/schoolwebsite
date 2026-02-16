<?php
/* Template Name: Admission Enquiry */
get_header();
?>

<main class="admission-enquiry-page">

  <section class="enquiry-hero">
    <div class="container">
      <h1>Admission Enquiry</h1>
      <p>Please fill the form below. Our admission team will contact you.</p>
    </div>
  </section>

  <section class="enquiry-form-section">
    
  <div class="container">
        <?php if (isset($_GET['success']) && $_GET['success'] == '1') : ?>
  <div class="admission-success-message">
    <strong>Thank you!</strong> Your admission enquiry has been submitted successfully.
    Our team will contact you shortly.
  </div>
<?php endif; ?>

      <form method="post" class="admission-form">

        <?php wp_nonce_field('admission_enquiry_action', 'admission_enquiry_nonce'); ?>

        <div class="form-group">
          <label>Parent Name</label>
          <input
          type="text"
          name="parent_name"
          maxlength="40"
          pattern="[A-Za-z\s]+"
          title="Only alphabets allowed (max 40 characters)"
          required>
        </div>

        <div class="form-group">
          <label>Phone Number</label>
          <div class="phone-field">
            <span class="country-code">+91</span>
            <input
            type="tel"
            name="phone"
            pattern="[0-9]{10}"
            maxlength="10"
            minlength="10"
            title="Enter a valid 10-digit phone number"
            required>
            </div>
        </div>

        <div class="form-group">
          <label>Email</label>
          <input
            type="email"
            name="email"
            pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}"
            title="Enter a valid email address" required>
        </div>

        <div class="form-group">
          <label>Child Name</label>
          <input
            type="text"
            name="child_name"
            maxlength="40"
            pattern="[A-Za-z\s]+"
            title="Only alphabets allowed (max 40 characters)"
            required>
        </div>

        <div class="form-group">
          <label>Class Applying For</label>
          <select name="class">
            <option>Playgroup</option>
            <option>KG</option>
            <option>Class I</option>
            <option>Class II</option>
            <option>Class III</option>
            <option>Class IV</option>
            <option>Class V</option>
            <option>Class VI+</option>
          </select>
        </div>

        <div class="form-group">
          <label>Message</label>
          <input
            type="text"
            name="message"
            maxlength="250"
            pattern="[A-Za-z0-9 ,.?!\n\r]{1,250}"
            title="Only letters, numbers and basic punctuation allowed (max 250 characters)"
            required >
        </div>

        <button type="submit" name="submit_admission_enquiry">
          Submit Enquiry
        </button>

      </form>

    </div>
  </section>

</main>

<?php get_footer(); ?>