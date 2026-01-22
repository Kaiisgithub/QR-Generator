document.addEventListener('DOMContentLoaded', () => {
    // grabbing the dom elements cuz we need em
    const contentInput   = document.getElementById('contentInput');
    const colorDots      = document.getElementById('colorDots');
    const colorBg        = document.getElementById('colorBg');
    const qrImg          = document.getElementById('qrImg');
    const downloadBtn    = document.getElementById('downloadBtn');
    const loading        = document.getElementById('loading');
    const placeholder    = document.getElementById('placeholder');
    const tabs           = document.querySelectorAll('.tab');
    const step3Num       = document.getElementById('step3Num');
    const contentLabel   = document.getElementById('contentLabel');
    
    // pdf stuff
    const pdfInput       = document.getElementById('pdfInput');
    const fileLabelText  = document.getElementById('fileLabelText');
    const fileUploadArea = document.getElementById('fileUploadArea');

    // keeping track of the state so it doesnt break
    let currentMode = 'url';
    let typingTimer = null;
    let lastGeneratedText = '';
    let lastGeneratedDots = '';
    let lastGeneratedBg = '';

    // --- GHOST MODE (makes it look grey/disabled) ---
    function setGhostMode(isGhost) {
        if (isGhost) {
            const dots = colorDots.value.replace('#', '');
            const bg   = colorBg.value.replace('#', '');
            
            // force a reload with timestamp so it actually shows up
            qrImg.src = `generate_fixed.php?text=StartTyping...&dots=${dots}&bg=${bg}&_t=${Date.now()}`;
            qrImg.classList.add('qr-placeholder');
            qrImg.style.display = 'block';
            
            // disable the button so they cant download garbage
            downloadBtn.disabled = true;
            if (placeholder) placeholder.style.display = 'block';
            if (step3Num) step3Num.classList.add('grey');
        } else {
            // bring it back to life
            qrImg.classList.remove('qr-placeholder');
            qrImg.style.display = 'block';
            
            downloadBtn.disabled = false;
            if (placeholder) placeholder.style.display = 'none';
            if (step3Num) step3Num.classList.remove('grey');
        }
    }

    // --- GENERATE QR CODE ---
    function updateQR() {
        let text = contentInput.value.trim();
        const dots = colorDots.value.replace('#', '');
        const bg   = colorBg.value.replace('#', '');
        
        // if input is empty just ghost it bro
        if (!text || text === '') {
            setGhostMode(true);
            lastGeneratedText = '';
            lastGeneratedDots = '';
            lastGeneratedBg = '';
            return;
        }

        // if nothing changed dont spam the generator lmao
        if (text === lastGeneratedText && dots === lastGeneratedDots && bg === lastGeneratedBg) {
            console.log('Skipped: No changes detected');
            return;
        }

        // update the tracker variables
        lastGeneratedText = text;
        lastGeneratedDots = dots;
        lastGeneratedBg = bg;
        
        setGhostMode(false);
        
        if (loading) loading.style.display = 'block';

        // timestamp hack so the browser doesnt serve old cache garbage
        const timestamp = Date.now();
        const url = `generate_fixed.php?text=${encodeURIComponent(text)}&dots=${dots}&bg=${bg}&_t=${timestamp}`;

        console.log('Generating QR for:', text.substring(0, 50));

        // setup listeners BEFORE src change or it might miss the event
        qrImg.onload = () => {
            if (loading) loading.style.display = 'none';
            console.log('QR Generated successfully');
        };
        
        qrImg.onerror = () => {
            if (loading) loading.style.display = 'none';
            console.error('QR Generation Failed');
        };

        // actually load the image now
        qrImg.src = url;
    }

    // --- SWITCHING TABS ---
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            currentMode = tab.dataset.type;

            // reset inputs on switch
            contentInput.value = '';
            lastGeneratedText = '';
            lastGeneratedDots = '';
            lastGeneratedBg = '';

            // handle ui changes for each mode
            if (currentMode === 'url') {
                contentInput.placeholder = 'E.g. https://www.google.com';
                contentInput.disabled = false;
                contentInput.style.display = 'block';
                fileUploadArea.style.display = 'none';
                if (contentLabel) contentLabel.textContent = 'Enter your Website';
            } else if (currentMode === 'text') {
                contentInput.placeholder = 'Write something...';
                contentInput.disabled = false;
                contentInput.style.display = 'block';
                fileUploadArea.style.display = 'none';
                if (contentLabel) contentLabel.textContent = 'Enter your Text';
            } else if (currentMode === 'pdf') {
                contentInput.placeholder = 'Upload a PDF...';
                contentInput.disabled = true;
                contentInput.style.display = 'block';
                fileUploadArea.style.display = 'block';
                if (contentLabel) contentLabel.textContent = 'Upload PDF File';
                if (pdfInput) pdfInput.value = '';
                if (fileLabelText) fileLabelText.textContent = 'Click to Upload PDF';
            }

            updateQR();
        });
    });

    // --- WATCH FOR TYPING ---
    contentInput.addEventListener('input', () => {
        clearTimeout(typingTimer);
        // debounce so we dont kill the server while typing
        typingTimer = setTimeout(() => {
            updateQR();
        }, 500);
    });

    colorDots.addEventListener('input', () => {
        clearTimeout(typingTimer);
        typingTimer = setTimeout(() => {
            updateQR();
        }, 300);
    });

    colorBg.addEventListener('input', () => {
        clearTimeout(typingTimer);
        typingTimer = setTimeout(() => {
            updateQR();
        }, 300);
    });

    // --- PDF UPLOAD STUFF ---
    if (pdfInput) {
        pdfInput.addEventListener('change', () => {
            const file = pdfInput.files[0];
            if (!file) return;
            
            // sanity check the file type
            if (file.type !== 'application/pdf') {
                alert('Please select a PDF file');
                pdfInput.value = '';
                return;
            }

            // 10MB limit cause we aint storing movies here
            const maxSize = 10 * 1024 * 1024;
            if (file.size > maxSize) {
                alert('File too large. Maximum size is 10MB');
                pdfInput.value = '';
                return;
            }

            fileLabelText.textContent = "Uploading...";
            if (loading) loading.style.display = 'block';

            const formData = new FormData();
            formData.append('pdf', file);

            fetch('upload.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.url) {
                    fileLabelText.textContent = file.name;
                    contentInput.value = data.url;
                    updateQR();
                } else {
                    fileLabelText.textContent = "Upload Failed";
                    alert("Error: " + (data.error || "Unknown error"));
                    if (loading) loading.style.display = 'none';
                }
            })
            .catch(error => {
                console.error('Upload error:', error);
                fileLabelText.textContent = "Upload Failed";
                alert('Upload failed. Please try again.');
                if (loading) loading.style.display = 'none';
            });
        });
    }

    // --- DOWNLOAD THE PNG ---
    downloadBtn.addEventListener('click', () => {
        if (downloadBtn.disabled) return;
        
        // create a canvas to draw the image
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        const img = new Image();
        img.crossOrigin = "Anonymous";
        img.src = qrImg.src;

        img.onload = () => {
            canvas.width = 1000;
            canvas.height = 1000;
            
            // disable smoothing for crisp pixels
            ctx.imageSmoothingEnabled = false;
            ctx.drawImage(img, 0, 0, 1000, 1000);
            
            const link = document.createElement('a');
            const timestamp = new Date().toISOString().slice(0, 19).replace(/:/g, '-');
            link.download = `qrcode-${timestamp}.png`;
            link.href = canvas.toDataURL("image/png");
            
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            
            console.log('QR code downloaded');
        };

        img.onerror = () => {
            alert('Failed to download QR code. Please try generating it again.');
        };
    });

    // STARTING SW
    console.log('QR Generator initialized');
    setGhostMode(true);
});