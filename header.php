<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI-Powered Chatbots | Transform Your Business</title>
    <script src="https://cdn.tailwindcss.com/3.4.16"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#4F46E5',
                        secondary: '#10B981'
                    },
                    borderRadius: {
                        'none': '0px',
                        'sm': '4px',
                        DEFAULT: '8px',
                        'md': '12px',
                        'lg': '16px',
                        'xl': '20px',
                        '2xl': '24px',
                        '3xl': '32px',
                        'full': '9999px',
                        'button': '8px'
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
    <style>
        :where([class^="ri-"])::before {
            content: "\f3c2";
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        .hero-section {
            background-image: url('https://readdy.ai/api/search-image?query=Modern%2520tech%2520background%2520with%2520gradient%2520blue%2520to%2520purple%2520colors%2520on%2520the%2520right%2520side%2C%2520clean%2520white%2520space%2520on%2520the%2520left%2520for%2520text%2C%2520abstract%2520digital%2520patterns%2520suggesting%2520AI%2520and%2520machine%2520learning%2C%2520minimalist%2520design%2520with%2520subtle%2520tech%2520elements%2C%2520perfect%2520for%2520chatbot%2520website%2520hero%2520section&width=1920&height=800&seq=hero1&orientation=landscape');
            background-size: cover;
            background-position: center;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #4F46E5;
        }

        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .pricing-toggle:checked+.toggle-bg {
            background-color: #4F46E5;
        }

        .pricing-toggle:checked+.toggle-bg .toggle-dot {
            transform: translateX(100%);
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .template-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .custom-checkbox {
            display: none;
        }

        .custom-checkbox+label .checkbox-icon {
            border: 2px solid #d1d5db;
            border-radius: 4px;
            width: 20px;
            height: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .custom-checkbox:checked+label .checkbox-icon {
            background-color: #4F46E5;
            border-color: #4F46E5;
        }

        .custom-checkbox:checked+label .checkbox-icon i {
            display: inline-block;
            color: white;
        }

        .custom-checkbox+label .checkbox-icon i {
            display: none;
        }
    </style>
</head>