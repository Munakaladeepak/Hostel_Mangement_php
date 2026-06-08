<?php
/**
 * Renders a premium, interactive success or failure response template.
 * 
 * @param bool   $is_success Whether the task was successful.
 * @param string $title      Heading title of the card.
 * @param string $message    Main detailed message for the user.
 * @param string $home_url   Path to redirect back (e.g. Dashboard.html).
 * @param string $error_log  Optional database or technical error log string.
 */
function render_response($is_success, $title, $message, $home_url, $error_log = '') {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
    <!-- Google Fonts & Bootstrap Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #f8fafc;
        }

        /* Glassmorphism Card Container */
        .response-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 550px;
            padding: 40px;
            text-align: center;
            animation: fadeIn 0.6s ease-out;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Animated Icon Wrapper */
        .icon-wrapper {
            width: 100px;
            height: 100px;
            margin: 0 auto 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .icon-success {
            background: rgba(16, 185, 129, 0.1);
            border: 2px solid #10b981;
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.3);
        }

        .icon-failure {
            background: rgba(239, 68, 68, 0.1);
            border: 2px solid #ef4444;
            box-shadow: 0 0 20px rgba(239, 68, 68, 0.3);
        }

        /* Success & Failure Mark SVG styles */
        .icon-svg {
            width: 50px;
            height: 50px;
        }

        .checkmark__circle {
            stroke-dasharray: 166;
            stroke-dashoffset: 166;
            stroke-width: 2;
            stroke-miterlimit: 10;
            stroke: #10b981;
            fill: none;
            animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
        }

        .checkmark__check {
            transform-origin: 50% 50%;
            stroke-dasharray: 48;
            stroke-dashoffset: 48;
            stroke: #10b981;
            stroke-width: 3;
            fill: none;
            animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.6s forwards;
        }

        .cross__path {
            stroke-dasharray: 48;
            stroke-dashoffset: 48;
            stroke: #ef4444;
            stroke-width: 3;
            fill: none;
            animation: stroke 0.4s cubic-bezier(0.65, 0, 0.45, 1) 0.3s forwards;
        }

        @keyframes stroke {
            100% { stroke-dashoffset: 0; }
        }

        h1 {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 15px;
            letter-spacing: 0.5px;
        }

        .text-success-title {
            color: #34d399;
        }

        .text-failure-title {
            color: #f87171;
        }

        p.desc-text {
            color: #94a3b8;
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        /* Console styling for Logs */
        .log-console {
            background: #090d16;
            border: 1px solid rgba(239, 68, 68, 0.3);
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 30px;
            text-align: left;
            font-family: 'Courier New', Courier, monospace;
            font-size: 13px;
            color: #f87171;
            max-height: 150px;
            overflow-y: auto;
            word-break: break-all;
            white-space: pre-wrap;
        }

        .log-header {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #64748b;
            margin-bottom: 5px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* Buttons styling */
        .btn-action {
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 14px;
            border: none;
            width: 100%;
        }

        .btn-success-action {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .btn-success-action:hover {
            transform: scale(1.02);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
        }

        .btn-failure-action {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
        }

        .btn-failure-action:hover {
            transform: scale(1.02);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.5);
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        }
    </style>
</head>
<body>

    <div class="response-card">
        
        <!-- Icon Wrapper -->
        <div class="icon-wrapper <?php echo $is_success ? 'icon-success' : 'icon-failure'; ?>">
            <?php if ($is_success): ?>
                <!-- Green Success Check SVG -->
                <svg class="icon-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                    <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
                    <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
                </svg>
            <?php else: ?>
                <!-- Red Error Cross SVG -->
                <svg class="icon-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                    <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none" style="stroke: #ef4444;"/>
                    <path class="cross__path" d="M16 16 L36 36" />
                    <path class="cross__path" d="M36 16 L16 36" />
                </svg>
            <?php endif; ?>
        </div>

        <!-- Title -->
        <h1 class="<?php echo $is_success ? 'text-success-title' : 'text-failure-title'; ?>">
            <?php echo htmlspecialchars($title); ?>
        </h1>

        <!-- Description Message -->
        <p class="desc-text">
            <?php echo htmlspecialchars($message); ?>
        </p>

        <!-- Debugging Logs Panel if Failure and logs are present -->
        <?php if (!$is_success && !empty($error_log)): ?>
            <div class="log-console">
                <div class="log-header">
                    <span>Developer Error Logs</span>
                    <span class="badge bg-danger">Database / System</span>
                </div>
                <code><?php echo htmlspecialchars($error_log); ?></code>
            </div>
        <?php endif; ?>

        <!-- Redirect Button -->
        <a href="<?php echo htmlspecialchars($home_url); ?>" class="btn btn-action <?php echo $is_success ? 'btn-success-action' : 'btn-failure-action'; ?>">
            <?php echo $is_success ? 'Go to Home' : 'Go Back'; ?>
        </a>

    </div>

</body>
</html>
<?php
}
?>
