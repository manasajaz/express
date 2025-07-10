<?php include ('includes/header.php') ?>
<section class="our-banner inner-banner contact-banner">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h1>
                    Witness Excellence by Working with the top Industry Specialists
                </h1>
                <p>
                    Your dream of becoming a successful author is our mission. Therefore, don’t stay back; get ahold of
                    us today.
                </p>
                <div class="btn-block">
                    <a href="javascript:;" data-fancybox data-src="#popupform" class="btn btn-green">
                        Get Started <i class="fas fa-caret-right"></i>
                    </a>
                    <a href="javascript:;" class="chat open_chat_btn btn btn-white-border">
                        Live Chat
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="contact-us pattern-bg">
    <div class="container">
        <div class="heading text-center">
            <h6>
                Connect With Us
            </h6>
            <h2>
                We Would Love To Serve You
            </h2>
            <p>
                Our team of professionals is at your service round the clock. Don’t hesitate to approach us because we
                make things happen for our customers, and we would love to be your partner in making you a successful
                author. Fill in the details, and let our representatives contact you.
            </p>
        </div>
        <div class="wrapper">
            <img class="header-img" src="assets/images/contact-header.png" alt>
            <div class="row">
                <div class="col-md-7">
                    <div class="info-form">
                        <form class="app_contact_form leadform lfcta" action="send.php" method="Post">
                            <div class="row">
                                <div class="col-md-12">
                                    <input type="text" name="name" placeholder="Enter your Full Name"
                                        class="required form-control" required aria-required="true">
                                </div>
                                <div class="col-md-12">
                                    <input type="text" name="email" placeholder="Enter your Email Address"
                                        class="required email form-control" required aria-required="true">
                                </div>
                                <div class="col-md-12">
                                    <input type="text" name="phone_number" placeholder="Enter your Phone Number"
                                        class="required phone number form-control" required aria-required="true">
                                </div>
                                <div class="col-md-12">
                                    <textarea name="message" class="required form-control"
                                        placeholder="Enter Your Query Here" aria-required="true"></textarea>
                                    <button type="submit" class="btn btn-yellow c_btn lfbtn">Submit</button>
                                    <?php include('includes/hiddenfield.php') ?>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="bg">
                        <ul>
                            <h2>
                                Contact Details
                            </h2>
                            <li><a href="mailto:<?php echo contactEmail() ?>"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                        class="bi bi-envelope-fill" viewBox="0 0 16 16">
                                        <path
                                            d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414.05 3.555ZM0 4.697v7.104l5.803-3.558L0 4.697ZM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586l-1.239-.757Zm3.436-.586L16 11.801V4.697l-5.803 3.546Z" />
                                    </svg><?php echo contactEmail() ?></a>
                            </li>
                            <li>
                                <a href="<?php echo phoneNumberLink () ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                        class="bi bi-telephone-fill" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd"
                                            d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z" />
                                    </svg>
                                    <?php echo phoneNumberDisplay () ?> </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include ('includes/cta.php') ?>
<?php include ('includes/footer.php') ?>