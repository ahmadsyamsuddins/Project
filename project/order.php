<!-- <!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Order Action Figure</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" />
        <link rel="stylesheet" href="assets/css/style1.css" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    </head>
    <body>
    <form action="order.php" method="POST">
    <section class="order" id="order">
      <h3 class="sub-heading">Order Now</h3>
      <h1 class="heading">Free & Fast</h1>
      <form action="https://formspree.io/f/xxxxxx" method="POST">
        <div class="inputBox">
          <div class="input">
            <span>Your Name</span>
            <input type="text" placeholder="Enter Your Name">
          </div>
          <div class="input">
            <span>Your Number</span>
            <input type="number" placeholder="Enter Your Number">
          </div>
        </div>
        <div class="inputBox">
          <div class="input">
            <span>Your Order</span>
            <input type="text" placeholder="Enter Action Figure Name ">
          </div>
          <div class="input">
            <span>Additional Action Figure</span>
            <input type="test" placeholder="Add Action Figure">
          </div>
        </div>
        <div class="inputBox">
          <div class="input">
            <span>How Much</span>
            <input type="number" placeholder="How Many Order">
          </div>
          <div class="input">
            <span>Date and Time</span>
            <input type="datetime-local">
          </div>
        </div>
        <div class="inputBox">
          <div class="input">
            <span>Your Address</span>
            <textarea name="" placeholder="Enter Your Address" id="" cols="30" rows="10"></textarea>
          </div>
          <div class="input">
            <span>Your Message</span>
            <textarea name="" placeholder="Enter Your Message" id="" cols="30" rows="10"></textarea>
          </div>
</body>
</html>


        </div>
        <input type="submit" value="order now" class="btn">
      </form>
    </section>
    
</body>
</html> -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Action Figure</title>
    <link rel="stylesheet" href="assets/css/style1.css" />
</head>
<body>
<section class="order" id="order">
  <h3 class="sub-heading">Order Now</h3>
  <h1 class="heading">Free & Fast</h1>
  <form action="https://formspree.io/f/xkgzkowe" method="POST">
    <div class="inputBox">
      <div class="input">
        <span>Your Name</span>
        <input type="text" name="name" placeholder="Enter Your Name" required>
      </div>
      <div class="input">
        <span>Your Number</span>
        <input type="number" name="number" placeholder="Enter Your Number" required>
      </div>
    </div>
    <div class="inputBox">
      <div class="input">
        <span>Your Order</span>
        <input type="text" name="order" placeholder="Enter Action Figure Name" required>
      </div>
      <div class="input">
        <span>Your Email</span>
        <input type="email" name="email" placeholder="Enter Your Email" required>
      </div>
    </div>
    <div class="inputBox">
      <div class="input">
        <span>How Much</span>
        <input type="number" name="quantity" placeholder="How Many Order">
      </div>
      <div class="input">
        <span>Date and Time</span>
        <input type="datetime-local" name="date">
      </div>
    </div>
    <div class="inputBox">
      <div class="input">
        <span>Your Address</span>
        <textarea name="address" placeholder="Enter Your Address" cols="30" rows="10"></textarea>
      </div>
      <div class="input">
        <span>Your Message</span>
        <textarea name="message" placeholder="Enter Your Message" cols="30" rows="10"></textarea>
      </div>
    </div>
    <input type="submit" value="Order Now" class="btn">
  </form>
</section>
</body>
</html>