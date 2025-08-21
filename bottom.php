            </main>
        </div>
    </div>
    <script>
        // Disable context menu and text selection for the admin panel as well
        document.addEventListener('contextmenu', event => event.preventDefault());
        
        // Universal AJAX function for admin panel
        window.adminAjax = async function(url, options) {
            // Can add a loading spinner logic here if needed
            try {
                const response = await fetch(url, options);
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return await response.json();
            } catch (error) {
                console.error('AJAX Error:', error);
                alert('An error occurred. Please check the console.');
                return { success: false, message: 'Network or server error.' };
            }
        };
    </script>
</body>
</html>