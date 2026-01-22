<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>QR Generator</title>
  <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>" />
</head>
<body>
  <header class="topbar">
    <div class="brand">
      <div class="logoText">QR Generator</div>
    </div>
    <div class="topActions">
      <span class="thankYouText">Thank You For Using Us</span>
    </div>
  </header>

  <main class="page">
    <section class="builderCard">
      <div class="tabs">
        <button class="tab active" data-type="url">
          <span class="tabIcon">🌐</span> Website
        </button>
        <button class="tab" data-type="text">
          <span class="tabIcon">📝</span> Text
        </button>
        <button class="tab" data-type="pdf">
          <span class="tabIcon">📄</span> PDF
        </button>
      </div>

      <div class="grid">
        <div class="left">
          <div class="step">
            <div class="stepTitle">
              <span class="stepNum">1</span>
              <span>Complete the content</span>
            </div>
            
            <label class="label" id="contentLabel" for="contentInput">Enter your Website</label>
            
            <input id="contentInput" class="input" placeholder="E.g. https://www.google.com/" autocomplete="off"/>

            <div id="fileUploadArea" style="display: none; margin-top: 10px;">
                <input type="file" id="pdfInput" accept="application/pdf" style="display: none;" />
                <label for="pdfInput" class="btn secondary">
                    <span id="fileLabelText">Click to Upload PDF</span>
                </label>
                <div class="note">Upload your PDF. We will create a QR code for it.</div>
            </div>
          </div>

          <div class="divider"></div>

          <div class="step">
            <div class="stepTitle">
              <span class="stepNum">2</span>
              <span>Customize Colors</span>
            </div>
            
            <div style="display: flex; gap: 20px; margin-top: 15px;">
                <div class="color-group">
                    <label class="label" style="font-size: 14px;">Dots Color</label>
                    <div class="color-picker-box">
                        <input type="color" id="colorDots" value="#000000" class="color-input">
                        <span class="color-label">Pick Color</span>
                    </div>
                </div>

                <div class="color-group">
                    <label class="label" style="font-size: 14px;">Background</label>
                    <div class="color-picker-box">
                        <input type="color" id="colorBg" value="#ffffff" class="color-input">
                        <span class="color-label">Pick Color</span>
                    </div>
                </div>
            </div>
          </div>
        </div>

        <aside class="right">
          <div class="stepTitle">
            <span id="step3Num" class="stepNum grey">3</span>
            <span>Download your QR</span>
          </div>

          <div class="previewCard">
            <img id="qrImg" alt="QR Preview" style="display: none;" />
            <div id="placeholder" style="color: #ccc;">Enter content to generate</div>
            <div id="loading" style="display: none; color: #1d4ed8; font-weight: bold;">Generating...</div>
          </div>

          <div class="downloadRow">
            <button id="downloadBtn" class="btn download" disabled>
              Download PNG
            </button>
          </div>
        </aside>
      </div>
    </section>

    <section class="instructions">
      <h2>How to create a QR code?</h2>
      <div class="steps-grid">
        <div class="step-card">
          <div class="step-number">1</div>
          <div class="step-content">
              <h3>Choose the content</h3>
              <p>Select from options like Website, Text, or PDF files.</p>
          </div>
        </div>
        <div class="step-card">
            <div class="step-number">2</div>
            <div class="step-content">
                <h3>Customize design</h3>
                <p>Pick your favorite colors for the dots and background.</p>
            </div>
        </div>
        <div class="step-card">
            <div class="step-number">3</div>
            <div class="step-content">
                <h3>Download QR</h3>
                <p>Get your high-quality PNG file instantly.</p>
            </div>
        </div>
      </div>
    </section>

  </main>

  <script src="app.js?v=<?php echo time(); ?>"></script>
</body>
</html>