<?php
    require 'db.php';

    $stmt = $pdo->query("SELECT * FROM payments ORDER BY date DESC");
    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $total = 0;
    $count = count($payments);
    foreach ($payments as $p) {
        $total += $p['amount'];
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments Tracker - Track Your Expenses</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <section id="landing" class="landing-section">
        <div class="container">
            <header class="header">
                <div class="logo">
                    <span class="logo-icon">💰</span>
                    <h1>PayTracker</h1>
                </div>
            </header>
            
            <main class="hero">
                <div class="hero-content">
                    <h2 class="hero-title">Take Control of Your Expenses</h2>
                    <p class="hero-description">
                        Track your daily payments and expenses with ease. Our simple and intuitive 
                        interface helps you stay on top of your spending habits and manage your 
                        finances better.
                    </p>
                    
                    <div class="features">
                        <div class="feature">
                            <span class="feature-icon">📊</span>
                            <span>Real-time tracking</span>
                        </div>
                        <div class="feature">
                            <span class="feature-icon">💾</span>
                            <span>Server-side saving</span>
                        </div>
                        <div class="feature">
                            <span class="feature-icon">📱</span>
                            <span>Mobile friendly</span>
                        </div>
                    </div>
                    
                    <button id="getStartedBtn" class="cta-button">
                        Get Started
                        <span class="button-arrow">→</span>
                    </button>
                </div>
                
                <div class="hero-visual">
                    <div class="mock-tracker">
                        <div class="mock-header">Expenses</div>
                        <div class="mock-item">
                            <span>Coffee</span>
                            <span>$4.50</span>
                        </div>
                        <div class="mock-item">
                            <span>Lunch</span>
                            <span>$12.99</span>
                        </div>
                        <div class="mock-item">
                            <span>Gas</span>
                            <span>$45.00</span>
                        </div>
                        <div class="mock-total">Total: $62.49</div>
                    </div>
                </div>
            </main>
        </div>
    </section>

    <section id="tracker" class="tracker-section hidden">
        <div class="container">
            <header class="tracker-header">
                <div class="logo">
                    <span class="logo-icon">💰</span>
                    <h1>PayTracker</h1>
                </div>
                <button id="backToLanding" class="back-button">← Back to Home</button>
            </header>

            <main class="tracker-main">
                <div class="tracker-card">
                    <div class="total-section">
                        <h2>Total Expenses</h2>
                        <div id="totalAmount" class="total-amount">$<?php echo number_format($total, 2); ?></div>
                        <div class="total-count">
                            <span id="entryCount"><?php echo $count; ?></span> entries
                        </div>
                    </div>

                    <form id="paymentForm" class="payment-form" action="api-add.php" method="POST">
                        <h3>Add New Payment</h3>
                        <div class="form-group">
                            <label for="paymentReason">Description</label>
                            <input 
                                type="text" 
                                id="paymentReason" 
                                name="reason" placeholder="e.g., Coffee, Lunch, Gas"
                                required
                            >
                        </div>
                        <div class="form-group">
                            <label for="paymentAmount">Amount</label>
                            <input 
                                type="number" 
                                id="paymentAmount" 
                                name="amount" placeholder="0.00"
                                step="0.01"
                                min="0"
                                required
                            >
                        </div>
                        <button type="submit" class="add-button">Add Payment</button>
                    </form>
                </div>

                <div class="payments-list-card">
                    <div class="list-header">
                        <h3>Recent Payments</h3>
                        <a href="api-clear.php" id="clearAll" class="clear-button">Clear All</a>
                    </div>
                    <div id="paymentsList" class="payments-list">
                        
                        <?php if ($count === 0): ?>
                            <div class="empty-state">
                                <span class="empty-icon">📝</span>
                                <p>No payments recorded yet</p>
                                <p class="empty-subtitle">Add your first payment above to get started</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($payments as $payment): ?>
                                <div class="payment-item">
                                    <div class="payment-info">
                                        <div class="payment-reason"><?php echo htmlspecialchars($payment['reason']); ?></div>
                                        <div class="payment-date"><?php echo date('m/d/Y', strtotime($payment['date'])); ?></div>
                                    </div>
                                    <div class="payment-amount">$<?php echo number_format($payment['amount'], 2); ?></div>
                                    
                                    <a href="api-delete.php?id=<?php echo $payment['id']; ?>" class="delete-button">Delete</a>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>

                    </div>
                </div>
            </main>
        </div>
    </section>

    <script src="script.js"></script>
</body>
</html>
