<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Floor Cleaning - Service Connect</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0; padding: 0; box-sizing: border-box;
      font-family: 'Roboto', sans-serif;
    }

    body {
      background: #f5f5f5;
      padding: 20px;
    }

    .container {
      max-width: 1100px;
      margin: auto;
      background: #fff;
      padding: 30px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      display: flex;
      flex-wrap: wrap;
      gap: 30px;
      border-radius: 10px;
    }

    .info-box {
      flex: 1;
      min-width: 300px;
    }

    .info-box img {
      max-width: 100%;
      border-radius: 12px;
      margin-bottom: 15px;
    }

    .info-box h2 {
      color:  #004aad;
      margin-bottom: 10px;
    }

    .info-box p {
      color: #444;
      line-height: 1.6;
    }

    .form-box {
      flex: 1;
      min-width: 300px;
    }

    .form-box h3 {
      margin-bottom: 20px;
      color: #333;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    input, textarea, select {
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 16px;
    }

    textarea {
      resize: vertical;
    }

    button {
      padding: 12px;
      background:  #004aad;
      color: #fff;
      font-size: 16px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button:hover {
      background: #1565c0;
    }

    @media (max-width: 768px) {
      .container {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    
    <!-- Left: Image & Info -->
    <div class="info-box">
      <h2>Floor Cleaning - Service Connect</h2>
      <p> Clean and shiny floors create a great first impression and promote a healthier living environment. At Service Connect, we offer specialized floor cleaning services for all types of flooring—marble, tile, vinyl, wood, and more. </p>
      <img src="images/floor cleaning pic.jpg" alt="Floor Cleaning Service">
      <p>
         Our trained professionals use advanced machines and non-toxic cleaning agents to remove stains, dirt, and grime, restoring the original shine and finish of your floors. Whether it’s a home, office, or commercial space, we ensure a spotless, slip-free, and polished floor that looks as good as new. Experience the difference with Service Connect’s expert floor care.
      </p>
    </div>

    <!-- Right: Booking Form -->
    <div class="form-box">
      <h3>Book Your Service</h3>
      <form action="#" method="post">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="tel" name="phone" placeholder="Phone Number" required>
        <input type="text" name="address" placeholder="Address / Location" required>
        
        <select name="floor_type" required>
          <option value="">Select Floor Type</option>
          <option>Marble</option>
          <option>Tile</option>
          <option>Wooden</option>
          <option>Vinyl</option>
          <option>Granite</option>
        </select>

        <select name="service_type" required>
          <option value="">Type of Cleaning</option>
          <option>Deep Cleaning</option>
          <option>Scrubbing</option>
          <option>Polishing</option>
          <option>Stain Removal</option>
        </select>

        <textarea name="details" rows="4" placeholder="Describe the area or any concerns (optional)"></textarea>

        <input type="datetime-local" name="preferred_time" required>

        <button type="submit">Submit Request</button>
      </form>
    </div>
  </div>

</body>
</html>
