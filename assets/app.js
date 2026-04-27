document.addEventListener("DOMContentLoaded", () => {
    // Intercept clicks on any internal routing links
    document.body.addEventListener("click", e => {
        const link = e.target.closest('a');
        
        // Match standard internal PHP navigation (e.g. ?page=doctors)
        if (link && link.getAttribute('href') && link.getAttribute('href').startsWith('?page=')) {
            e.preventDefault();
            const url = link.getAttribute('href'); // e.g., ?page=book&doctor_id=123
            
            // If it's a sidebar link, update the active ui state immediately
            if(link.classList.contains('nav-link')) {
                document.querySelectorAll('.nav-link').forEach(el => el.classList.remove('active'));
                link.classList.add('active');
            } else {
                // Determine if there's a corresponding sidebar link to highlight
                const paramMatch = url.match(/\?page=([a-zA-Z0-9_]+)/);
                if(paramMatch) {
                    const page = paramMatch[1];
                    document.querySelectorAll('.nav-link').forEach(el => {
                        el.classList.remove('active');
                        if(el.getAttribute('href').includes(`?page=${page}`)) {
                            el.classList.add('active');
                        }
                    });
                }
            }

            // Visual feedback
            const currentMain = document.querySelector('.main-content');
            if (currentMain) {
                currentMain.style.opacity = '0.5';
                currentMain.style.transition = 'opacity 0.2s ease';
            }

            // Fetch new content in the background (Ajax)
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, "text/html");
                    
                    const newMain = doc.querySelector('.main-content');
                    
                    if (newMain && currentMain) {
                        // Swap out the old main content block for the newly downloaded one
                        currentMain.innerHTML = newMain.innerHTML;
                        
                        // Push to browser history seamlessly
                        window.history.pushState({}, "", url);
                        
                        // Restore opacity smoothly
                        currentMain.style.opacity = '1';
                        
                        // Update page title natively
                        if(doc.title) {
                            document.title = doc.title;
                        }
                    } else {
                        window.location = url; // Fallback
                    }
                })
                .catch(err => {
                    console.error("Navigation error", err);
                    window.location = url; // Hard refresh if script fails
                });
        }
    });

    // Handle browser's native 'Back' and 'Forward' buttons gracefully
    window.addEventListener("popstate", () => {
        window.location.reload();
    });
});
