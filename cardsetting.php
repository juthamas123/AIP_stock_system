<?php

/**
 * settings.php
 * * PHP equivalent of the React Settings component, providing a responsive
 * two-column layout using Tailwind CSS.
 * * Includes simple placeholder functions for CardSettings and CardProfile.
 */

// --- Placeholder Functions for Cards ---

/**
 * Mimics the content of the CardSettings component (8/12 width).
 */
function renderCardSettings() {
    // Styling based on Tailwind CSS classes to look like a clean card
    echo '<div class="bg-white shadow-2xl rounded-xl p-8 transition duration-300 hover:shadow-3xl">';
    echo '  <h2 class="text-2xl font-extrabold text-gray-800 border-b-2 border-indigo-200 pb-3 mb-6 flex items-center">';
    echo '    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37a1.724 1.724 0 002.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>';
    echo '    Account Settings (CardSettings)';
    echo '  </h2>';
    echo '  <p class="text-gray-600 mb-4">You can update your user information and security preferences here. This is the main content block.</p>';
    // Mock Form Content
    echo '  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">';
    echo '    <input type="text" placeholder="First Name" class="p-3 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">';
    echo '    <input type="email" placeholder="Email Address" class="p-3 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">';
    echo '  </div>';
    echo '  <button class="mt-6 w-full bg-indigo-600 text-white p-3 rounded-lg font-semibold hover:bg-indigo-700 transition duration-150 shadow-md hover:shadow-lg">Save Changes</button>';
    echo '</div>';
}

/**
 * Mimics the content of the CardProfile component (4/12 width).
 */
function renderCardProfile() {
    // Styling based on Tailwind CSS classes
    echo '<div class="bg-white shadow-2xl rounded-xl p-8 text-center sticky top-4 transition duration-300 hover:shadow-3xl">';
    echo '  <div class="mb-6">';
    echo '    <img src="https://placehold.co/128x128/6366F1/ffffff?text=U" alt="Profile Picture" class="rounded-full mx-auto mb-4 border-4 border-indigo-300 shadow-lg">';
    echo '    <h3 class="text-xl font-bold text-gray-900">John Doe</h3>';
    echo '    <p class="text-sm text-gray-500">Administrator</p>';
    echo '  </div>';
    echo '  <p class="text-gray-700 italic border-t pt-4 mt-4">';
    echo '    "This is a brief profile summary, often used for showing the user\'s avatar and quick stats."';
    echo '  </p>';
    echo '  <div class="mt-4 text-sm text-indigo-600 font-medium">Joined: Oct 2023</div>';
    echo '</div>';
}


// --- Layout (Admin.js) Wrapper ---

/**
 * Mimics the Admin.js layout wrapper structure (HTML skeleton, header, etc.).
 * @param string $content The main content to be inserted into the layout.
 */
function renderAdminLayout($content) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>User Settings | PHP/Tailwind</title>
        <!-- Load Tailwind CSS via CDN for styling -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            // Configure Tailwind to use the Inter font (best practice)
            tailwind.config = {
              theme: {
                extend: {
                  fontFamily: {
                    sans: ['Inter', 'sans-serif'],
                  },
                }
              }
            }
        </script>
        <style>
            /* Apply a clean background and font */
            body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
        </style>
    </head>
    <body class="min-h-screen">
        <!-- HEADER: Equivalent to Admin Layout Header -->
        <header class="bg-white shadow-lg p-6 mb-8 border-b border-indigo-100">
            <div class="container mx-auto">
                <h1 class="text-3xl font-extrabold text-indigo-700">Admin Panel: Settings</h1>
            </div>
        </header>
        
        <!-- MAIN CONTENT AREA -->
        <main class="container mx-auto px-4 py-8">
            <?php echo $content; ?>
        </main>
        
        <!-- FOOTER: Equivalent to Admin Layout Footer -->
        <footer class="text-center p-6 text-gray-500 mt-10 border-t border-gray-200">
            <p>&copy; <?php echo date("Y"); ?> PHP Settings Layout Example | Backend Equivalent</p>
        </footer>
    </body>
    </html>
    <?php
}

// --- Main Settings Page Logic ---

// 1. Start output buffering to capture the main page content
ob_start();
?>

<!-- Start of the responsive layout container -->
<div class="flex flex-wrap -mx-4">
    
    <!-- Left Column (Main Settings Card) -->
    <!-- Equivalent to w-full lg:w-8/12 px-4 -->
    <div class="w-full lg:w-8/12 px-4 mb-6 lg:mb-0">
        <?php renderCardSettings(); ?>
    </div>

    <!-- Right Column (Profile Card) -->
    <!-- Equivalent to w-full lg:w-4/12 px-4 -->
    <div class="w-full lg:w-4/12 px-4">
        <?php renderCardProfile(); ?>
    </div>

</div>

<?php
// 2. Get the captured content and clean the buffer
$pageContent = ob_get_clean();

// 3. Render the content within the Admin layout structure
renderAdminLayout($pageContent);
?>
