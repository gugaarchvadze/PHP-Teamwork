<?php include 'header.php'; ?>

  <section class="slider_section">
    <div class="dot_design">
      <img src="images/dots.png" alt="">
    </div>
    <div id="customCarousel1" class="carousel slide" data-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <div class="container">
            <div class="row">
              <div class="col-md-6">
                <div class="detail-box">
                  <div class="play_btn">
                    <button>
                      <i class="fa fa-play" aria-hidden="true"></i>
                    </button>
                  </div>
                  <h1>
                    Mico <br>
                    <span>Hospital</span>
                  </h1>
                  <p>
                    when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to
                  </p>
                  <a href="contact.php">Contact Us</a>
                </div>
              </div>
              <div class="col-md-6">
                <div class="img-box">
                  <img src="images/slider-img.jpg" alt="">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="carousel_btn-box">
        <a class="carousel-control-prev" href="#customCarousel1" role="button" data-slide="prev">
          <i class="fa fa-angle-left" aria-hidden="true"></i>
          <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#customCarousel1" role="button" data-slide="next">
          <i class="fa fa-angle-right" aria-hidden="true"></i>
          <span class="sr-only">Next</span>
        </a>
      </div>
    </div>
  </section>

  <!-- Book Appointment -->
  <section class="book_section layout_padding">
    <div class="container">
      <div class="row">
        <div class="col">
          <form action="data.php" method="POST">
            <input type="hidden" name="form_type" value="appointment">
            <h4>BOOK <span>APPOINTMENT</span></h4>
            <div class="form-row">
              <div class="form-group col-lg-4">
                <label for="inputPatientName">Patient Name</label>
                <input type="text" name="patient_name" class="form-control" id="inputPatientName" placeholder="" required>
              </div>
              <div class="form-group col-lg-4">
                <label for="inputDoctorName">Doctor's Name</label>
                <select name="doctor_name" class="form-control wide" id="inputDoctorName">
                  <option value="Normal distribution">Normal distribution</option>
                  <option value="Dr. Hennry">Dr. Hennry</option>
                  <option value="Dr. Jenni">Dr. Jenni</option>
                  <option value="Dr. Morco">Dr. Morco</option>
                </select>
              </div>
              <div class="form-group col-lg-4">
                <label for="inputDepartmentName">Department's Name</label>
                <select name="department" class="form-control wide" id="inputDepartmentName">
                  <option value="Normal distribution">Normal distribution</option>
                  <option value="Nephrology">Nephrology</option>
                  <option value="Eye Care">Eye Care</option>
                  <option value="Pediatrics">Pediatrics</option>
                  <option value="Parental Care">Parental Care</option>
                </select>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-lg-4">
                <label for="inputPhone">Phone Number</label>
                <input type="number" name="phone" class="form-control" id="inputPhone" placeholder="XXXXXXXXXX" required>
              </div>
              <div class="form-group col-lg-4">
                <label for="inputSymptoms">Symptoms</label>
                <input type="text" name="symptoms" class="form-control" id="inputSymptoms" placeholder="">
              </div>
              <div class="form-group col-lg-4">
                <label for="inputDate">Choose Date</label>
                <div class="input-group date" id="inputDate" data-date-format="mm-dd-yyyy">
                  <input type="text" name="date" class="form-control" readonly>
                  <span class="input-group-addon date_icon">
                    <i class="fa fa-calendar" aria-hidden="true"></i>
                  </span>
                </div>
              </div>
            </div>
            <div class="btn-box">
              <button type="submit" class="btn">Submit Now</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- About -->
  <section class="about_section">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <div class="img-box">
            <img src="images/about-img.jpg" alt="">
          </div>
        </div>
        <div class="col-md-6">
          <div class="detail-box">
            <div class="heading_container">
              <h2>About <span>Hospital</span></h2>
            </div>
            <p>
              has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English. Many desktop publishing packages and web page editors has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English. Many desktop publishing packages and web page editors
            </p>
            <a href="about.php">Read More</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Hospital Treatment -->
  <section class="treatment_section layout_padding">
    <div class="side_img">
      <img src="images/treatment-side-img.jpg" alt="">
    </div>
    <div class="container">
      <div class="heading_container heading_center">
        <h2>Hospital <span>Treatment</span></h2>
      </div>
      <div class="row">
        <div class="col-md-6 col-lg-3">
          <div class="box">
            <div class="img-box"><img src="images/t1.png" alt=""></div>
            <div class="detail-box">
              <h4>Nephrologist Care</h4>
              <p>alteration in some form, by injected humour, or randomised words which don't look even slightly e sure there isn't anything</p>
              <a href="treatment.php">Read More</a>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="box">
            <div class="img-box"><img src="images/t2.png" alt=""></div>
            <div class="detail-box">
              <h4>Eye Care</h4>
              <p>alteration in some form, by injected humour, or randomised words which don't look even slightly e sure there isn't anything</p>
              <a href="treatment.php">Read More</a>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="box">
            <div class="img-box"><img src="images/t3.png" alt=""></div>
            <div class="detail-box">
              <h4>Pediatrician Clinic</h4>
              <p>alteration in some form, by injected humour, or randomised words which don't look even slightly e sure there isn't anything</p>
              <a href="treatment.php">Read More</a>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="box">
            <div class="img-box"><img src="images/t4.png" alt=""></div>
            <div class="detail-box">
              <h4>Parental Care</h4>
              <p>alteration in some form, by injected humour, or randomised words which don't look even slightly e sure there isn't anything</p>
              <a href="treatment.php">Read More</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Our Doctors -->
  <section class="team_section layout_padding">
    <div class="container">
      <div class="heading_container heading_center">
        <h2>Our <span>Doctors</span></h2>
      </div>
      <div class="carousel-wrap">
        <div class="owl-carousel team_carousel">
          <div class="item">
            <div class="box">
              <div class="img-box">
                <img src="images/team1.jpg" alt="">
              </div>
              <div class="detail-box">
                <h5>Hennry</h5>
                <h6>MBBS</h6>
                <div class="social_box">
                  <a href=""><i class="fa fa-facebook" aria-hidden="true"></i></a>
                  <a href=""><i class="fa fa-twitter" aria-hidden="true"></i></a>
                  <a href=""><i class="fa fa-linkedin" aria-hidden="true"></i></a>
                  <a href=""><i class="fa fa-instagram" aria-hidden="true"></i></a>
                </div>
              </div>
            </div>
          </div>
          <div class="item">
            <div class="box">
              <div class="img-box">
                <img src="images/team2.jpg" alt="">
              </div>
              <div class="detail-box">
                <h5>Jenni</h5>
                <h6>MBBS</h6>
                <div class="social_box">
                  <a href=""><i class="fa fa-facebook" aria-hidden="true"></i></a>
                  <a href=""><i class="fa fa-twitter" aria-hidden="true"></i></a>
                  <a href=""><i class="fa fa-linkedin" aria-hidden="true"></i></a>
                  <a href=""><i class="fa fa-instagram" aria-hidden="true"></i></a>
                </div>
              </div>
            </div>
          </div>
          <div class="item">
            <div class="box">
              <div class="img-box">
                <img src="images/team3.jpg" alt="">
              </div>
              <div class="detail-box">
                <h5>Morco</h5>
                <h6>MBBS</h6>
                <div class="social_box">
                  <a href=""><i class="fa fa-facebook" aria-hidden="true"></i></a>
                  <a href=""><i class="fa fa-twitter" aria-hidden="true"></i></a>
                  <a href=""><i class="fa fa-linkedin" aria-hidden="true"></i></a>
                  <a href=""><i class="fa fa-instagram" aria-hidden="true"></i></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimonial -->
  <section class="client_section layout_padding">
    <div class="container">
      <div class="heading_container heading_center">
        <h2><span>Testimonial</span></h2>
      </div>
    </div>
    <div class="container px-0">
      <div id="customCarousel2" class="carousel carousel-fade" data-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="box">
              <div class="client_info">
                <div class="client_name">
                  <h5>Morijorch</h5>
                  <h6>Default model text</h6>
                </div>
                <i class="fa fa-quote-left" aria-hidden="true"></i>
              </div>
              <p>
                Editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).
              </p>
            </div>
          </div>
          <div class="carousel-item">
            <div class="box">
              <div class="client_info">
                <div class="client_name">
                  <h5>Rochak</h5>
                  <h6>Default model text</h6>
                </div>
                <i class="fa fa-quote-left" aria-hidden="true"></i>
              </div>
              <p>
                Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like). Editors now use Lorem Ipsum as their default model text.
              </p>
            </div>
          </div>
          <div class="carousel-item">
            <div class="box">
              <div class="client_info">
                <div class="client_name">
                  <h5>Bradwill</h5>
                  <h6>Default model text</h6>
                </div>
                <i class="fa fa-quote-left" aria-hidden="true"></i>
              </div>
              <p>
                Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy.
              </p>
            </div>
          </div>
        </div>
        <div class="carousel_btn-box">
          <a class="carousel-control-prev" href="#customCarousel2" role="button" data-slide="prev">
            <i class="fa fa-angle-left" aria-hidden="true"></i>
            <span class="sr-only">Previous</span>
          </a>
          <a class="carousel-control-next" href="#customCarousel2" role="button" data-slide="next">
            <i class="fa fa-angle-right" aria-hidden="true"></i>
            <span class="sr-only">Next</span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Get In Touch -->
  <section class="contact_section layout_padding-bottom">
    <div class="container">
      <div class="heading_container">
        <h2>Get In <span>Touch</span></h2>
      </div>
      <div class="row">
        <div class="col-md-7">
          <div class="form_container">
            <form action="data.php" method="POST">
              <input type="hidden" name="form_type" value="contact">
              <div>
                <input type="text" name="full_name" placeholder="Full Name" required />
              </div>
              <div>
                <input type="email" name="email" placeholder="Email" required />
              </div>
              <div>
                <input type="text" name="phone_contact" placeholder="Phone Number" />
              </div>
              <div>
                <input type="text" name="message" class="message-box" placeholder="Message" />
              </div>
              <div class="btn_box">
                <button type="submit">SEND</button>
              </div>
            </form>
          </div>
        </div>
        <div class="col-md-5">
          <div class="img-box">
            <img src="images/contact-img.jpg" alt="">
          </div>
        </div>
      </div>
    </div>
  </section>

<?php include 'footer.php'; ?>