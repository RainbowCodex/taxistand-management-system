<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaxiStand | Professional Ride Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; color: #f8fafc; line-height: 1.6; }

        /* --- NAVIGATION --- */
        nav {
            display: flex; justify-content: space-between; align-items: center;
            padding: 15px 8%; background: rgba(15, 23, 42, 0.98);
            backdrop-filter: blur(15px); position: fixed; width: 100%; top: 0; z-index: 1000;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .logo { font-size: 24px; font-weight: 800; color: #f1c40f; text-transform: uppercase; }
        .nav-buttons a { text-decoration: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; font-size: 14px; margin-left: 10px; transition: 0.3s; }
        .btn-login { color: #f8fafc; border: 1px solid #334155; }
        .btn-register { background: #f1c40f; color: #0f172a; }

        /* --- HERO SECTION --- */
        .hero {
            height: 90vh; display: flex; align-items: center; justify-content: center; text-align: center;
            /* Updated to a more reliable Pexels Image */
            background: linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.8)), 
                        url('https://images.pexels.com/photos/385997/pexels-photo-385997.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1');
            background-size: cover; background-position: center; border-bottom: 4px solid #f1c40f;
        }
        .hero h1 { font-size: 4rem; margin-bottom: 20px; font-weight: 800; }
        .hero h1 span { color: #f1c40f; }

        /* --- INFO SECTION --- */
        .info-section {
            padding: 100px 8%; display: flex; align-items: center; gap: 60px; flex-wrap: wrap;
            background: #0f172a;
        }
        .info-text { flex: 1; min-width: 350px; }
        .info-image { flex: 1; min-width: 350px; position: relative; }
        .info-image img { 
            width: 100%; border-radius: 25px; 
            box-shadow: 0 30px 60px rgba(0,0,0,0.6);
            border: 2px solid #334155;
        }

        /* --- FEATURES SECTION --- */
        .features { padding: 80px 8%; display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px; background: #111827; }
        .feature-card {
            background: #1e293b; padding: 50px 30px; border-radius: 25px; text-align: center;
            border: 1px solid #334155; transition: all 0.4s ease;
        }
        .feature-card i { font-size: 50px; color: #f1c40f; margin-bottom: 25px; display: block; }
        .feature-card h3 { font-size: 24px; margin-bottom: 15px; }
        .feature-card:hover { 
            transform: translateY(-15px); 
            border-color: #f1c40f;
            box-shadow: 0 20px 40px rgba(241, 196, 15, 0.1);
        }

        footer { text-align: center; padding: 60px; background: #0f172a; color: #64748b; font-size: 14px; border-top: 1px solid #334155; }
    </style>
</head>
<body>

    <nav>
        <div class="logo"><i class="fas fa-taxi"></i> TaxiStand</div>
        <div class="nav-buttons">
            <a href="passenger/login.php" class="btn-login">Login</a>
            <a href="passenger/register.php" class="btn-register">Register</a>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-content">
            <h1>Premium <span>Taxi Stand</span><br>Management System</h1>
            <p style="font-size: 1.3rem; color: #cbd5e1; margin-bottom: 35px; max-width: 800px; margin-left: auto; margin-right: auto;">
                The most efficient platform for managing taxi fleets, driver schedules, and passenger bookings in real-time.
            </p>
            <a href="passenger/register.php" class="btn-register" style="padding: 18px 50px; font-size: 18px; text-decoration: none; border-radius: 12px; font-weight: 800;">Get Started Now</a>
        </div>
    </section>

    <section class="info-section">
        <div class="info-text">
            <h2 style="font-size: 3rem; color: #f1c40f; margin-bottom: 25px; line-height: 1.2;">Why Choose Our <br>Management System?</h2>
            <p style="margin-bottom: 25px; font-size: 1.1rem; color: #94a3b8;">We provide an all-in-one solution for modern transport companies. From driver tracking to automated fare calculation, we handle the technology so you can focus on the journey.</p>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; color: #4ade80; font-weight: 600;">
                <div><i class="fas fa-check-circle"></i> 24/7 Support</div>
                <div><i class="fas fa-check-circle"></i> Live Tracking</div>
                <div><i class="fas fa-check-circle"></i> Secure Payments</div>
                <div><i class="fas fa-check-circle"></i> Fleet Analytics</div>
            </div>
        </div>
        <div class="info-image">
            <img src="https://images.pexels.com/photos/4606344/pexels-photo-4606344.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" alt="Taxi Booking">
        </div>
    </section>

    <section class="features">
        <div class="feature-card">
            <i class="fas fa-user-tie"></i>
            <h3>Driver Portal</h3>
            <p>Drivers can manage their shifts, view assigned bookings, and track daily earnings easily.</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-route"></i>
            <h3>Smart Routing</h3>
            <p>Our system calculates the fastest routes to save time and reduce fuel costs for every trip.</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-user-shield"></i>
            <h3>Admin Control</h3>
            <p>Complete control over user roles, driver approvals, and system-wide performance reports.</p>
        </div>
    </section>

    <footer>
        <p>&copy; 2026 ONLINE TAXI STAND MANAGEMENT SYSTEM | Built by Full-Stack Developers</p>
    </footer>

</body>
</html>