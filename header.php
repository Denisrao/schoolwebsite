<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<header class="site-header">
  <div class="top-banner">
    <div class="marquee">
    <span>ADMISSIONS OPEN FOR 2027-28 SESSION &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;•
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; AFFILIATED TO CBSE &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      • &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; PLAYGROUP TO CLASS X &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      • &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; TRANSPORT FACILITY AVAILABLE &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      • &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; SCHOOL OFFICE TIMING: 08:00AM TO 02:00PM &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      • &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; CONTACT US
    </span>
  </div>
  </div>
  <div class="header-container">
    <div class="logo">
  <a href="<?php echo home_url(); ?>">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/br public school logo.png" alt="BR Public School Logo">
  </a>
</div>

<div class="header-center">
  <h1 class="school-name">BR PUBLIC SCHOOL</h1>

  <nav class="main-nav">
  <ul class="menu">

    <!-- ABOUT -->
    <li class="menu-item has-mega">
      <a href="<?php echo site_url('/about'); ?>">ABOUT</a>
      <div class="mega-menu">
        <div class="mega-container">
          <div class="mega-column">
            <h4>About BRPS</h4>
            <a href="<?php echo site_url('/about/mission'); ?>">Mission</a>
            <a href="<?php echo site_url('/about/vision'); ?>">Vision</a>
            <a href="<?php echo site_url('/about/principals-message'); ?>">Principal's Message</a>
          </div>
          <div class="mega-column">
            <h4>Leadership</h4>
            <a href="<?php echo site_url('/about/managers-message'); ?>">Manager's Message</a>
            <a href="<?php echo site_url('/about/teachers-message'); ?>">Teacher's Message</a>
            <a href="<?php echo site_url('/about/management-message'); ?>">Management Message</a>
          </div>
          <div class="mega-column">
            <h4>Campus</h4>
            <a href="#">Information</a>
            <a href="<?php echo site_url('/about/facilities'); ?>">Facilities</a>
            <a href="<?php echo site_url('/about/safety-security'); ?>">Safety & Security</a>
          </div>
        </div>
      </div>
    </li>

    <!-- ACADEMICS -->
    <li class="menu-item has-mega">
      <a href="<?php echo site_url('/academics'); ?>">ACADEMICS</a>
      <div class="mega-menu">
        <div class="mega-container">
          <div class="mega-column">
            <h4>Curriculum</h4>
            <a href="<?php echo site_url('/academics/cbse-curriculum'); ?>">CBSE Curriculum</a>
            <a href="<?php echo site_url('/academics/academic-calendar'); ?>">Academic Calendar</a>
            <a href="<?php echo site_url('/academics/examination-schedule'); ?>">Examination Schedule</a>
          </div>
          <div class="mega-column">
            <h4>Classes & Syllabus</h4>
            <a href="<?php echo site_url('/academics/playgroup'); ?>">Playgroup & Kindergarten</a>
            <a href="<?php echo site_url('/academics/primary'); ?>">Primary School</a>
            <a href="<?php echo site_url('/academics/middle-secondary'); ?>">Middle & Secondary</a>
          </div>
          <div class="mega-column">
            <h4>Faculty</h4>
            <a href="<?php echo site_url('/academics/teaching-staff'); ?>">Teaching Staff</a>
            <a href="<?php echo site_url('/academics/faculty-development'); ?>">Faculty Development</a>
          </div>
        </div>
      </div>
    </li>

    <!-- ADMISSIONS -->
    <li class="menu-item has-mega">
      <a href="<?php echo site_url('/admissions'); ?>">ADMISSIONS</a>
      <div class="mega-menu">
        <div class="mega-container">
          <div class="mega-column">
            <h4>Admission Process</h4>
            <a href="<?php echo site_url('admissions/admission-guidelines'); ?>">Admission Guidelines</a>
            <a href="<?php echo site_url('admissions/criteria'); ?>">Age Criteria</a>
            <a href="<?php echo site_url('admissions/documents'); ?>">Required Documents</a>
            <a href="<?php echo site_url('admissions/seats'); ?>">Available Seats</a>
          </div>
          <div class="mega-column">
            <h4>Apply</h4>
            <a href="<?php echo site_url('admissions/admission-form'); ?>">Admission Form</a>
            <a href="<?php echo site_url('admissions/fee-structure'); ?>">Fee Structure</a>
            <a href="<?php echo site_url('admission-enquiry'); ?>">Admission Enquiry</a>
          </div>
          <div class="mega-column">
            <h4>Support</h4>
            <a href="<?php echo site_url('admissions/timings'); ?>">School Timings</a>
            <a href="<?php echo site_url('admissions/transport-facility'); ?>">Transport Facility</a>
          </div>
        </div>
      </div>
    </li>

    <!-- ACTIVITIES -->
    <li class="menu-item has-mega">
      <a href="<?php echo site_url('/activities'); ?>">ACTIVITIES</a>
      <div class="mega-menu">
        <div class="mega-container">
          <div class="mega-column">
            <h4>Co-Curricular</h4>
            <a href="<?php echo site_url('/activities/sports-meet'); ?>">Sports Meet</a>
            <a href="<?php echo site_url('/activities/science-fair'); ?>">Science Fair</a>
            <a href="<?php echo site_url('/activities/carnival'); ?>">Carnival</a>
          </div>
          <div class="mega-column">
            <h4>Student Life</h4>
            <a href="<?php echo site_url('/activities/clubs-socities'); ?>">Clubs & Societies</a>
            <a href="<?php echo site_url('/activities/competitions'); ?>">Competitions</a>
          </div>
          <div class="mega-column">
            <h4>Events</h4>
            <a href="<?php echo site_url('/activities/annual-day'); ?>">Annual Day</a>
            <a href="<?php echo site_url('/activities/grandparents-day'); ?>">Grandparent's Day</a>
          </div>
        </div>
      </div>
    </li>

    <!-- CIRCULAR & NOTICES -->
    <li class="menu-item has-mega">
      <a href="<?php echo site_url('/circular-notices'); ?>">CIRCULAR & NOTICES</a>
      <div class="mega-menu">
        <div class="mega-container">
          <div class="mega-column">
            <h4>Notices</h4>
            <a href="<?php echo site_url('/latest-circulars'); ?>">Latest Circulars</a>
            <a href="<?php echo site_url('/holiday-notices'); ?>">Holiday Notices</a>
          </div>
          <div class="mega-column">
            <h4>Downloads</h4>
            <a href="<?php echo site_url('/notices'); ?>">School Notices</a>
          </div>
        </div>
      </div>
    </li>

    <!-- NEWS -->
    <li class="menu-item has-mega">
      <a href="<?php echo site_url('/news'); ?>">NEWS</a>
      <div class="mega-menu">
        <div class="mega-container">
          <div class="mega-column">
            <h4>School Updates</h4>
            <a href="<?php echo site_url('/news/latest-news'); ?>">Latest News</a>
            <a href="<?php echo site_url('news/achievements'); ?>">Achievements</a>
          </div>
          <div class="mega-column">
            <h4>Media</h4>
            <a href="<?php echo site_url('news/photo-gallery'); ?>">Photo Gallery</a>
            <a href="<?php echo site_url('news/press-coverage'); ?>">Press Coverage</a>
          </div>
        </div>
      </div>
    </li>

  </ul>
  </nav>
</div>
<div class="header-cta">
  <a href="tel:+916666666666" class="call-btn">
    📞 Call Now
  </a>
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</header>
