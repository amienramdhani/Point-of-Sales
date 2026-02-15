function printReceipt() {
    // Get logo and convert to base64
    const logoImg = document.getElementById("receiptLogo");
    let logoBase64 = "";

    if (logoImg && logoImg.complete) {
        try {
            const canvas = document.createElement("canvas");
            const ctx = canvas.getContext("2d");
            canvas.width = logoImg.naturalWidth || logoImg.width;
            canvas.height = logoImg.naturalHeight || logoImg.height;
            ctx.drawImage(logoImg, 0, 0);
            logoBase64 = canvas.toDataURL("image/png");
        } catch (e) {
            console.error("Error converting logo to base64:", e);
        }
    }

    // Get the print template
    let printContent = document.getElementById("printTemplate").innerHTML;

    // Replace logo src with base64 if available
    if (logoBase64) {
        printContent = printContent.replace(
            /id="receiptLogo"[^>]*src="[^"]*"/,
            `id="receiptLogo" src="${logoBase64}"`,
        );
    }

    // Create iframe for printing
    const iframe = document.createElement("iframe");
    iframe.style.position = "absolute";
    iframe.style.width = "0";
    iframe.style.height = "0";
    iframe.style.border = "none";

    document.body.appendChild(iframe);

    const iframeDoc = iframe.contentWindow.document;

    // Write the content to iframe
    iframeDoc.open();
    iframeDoc.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Print Receipt</title>
            <style>
                @media print {
                    @page {
                        size: 58mm 297mm;
                        margin: 0;
                    }
                    body {
                        margin: 0;
                        padding: 0;
                    }
                }
                body {
                    font-family: 'Courier New', monospace;
                    margin: 0;
                    padding: 0;
                    width: 58mm;
                }
            </style>
        </head>
        <body>
            ${printContent}
        </body>
        </html>
    `);
    iframeDoc.close();

    // Wait for content to load then print
    iframe.onload = function () {
        setTimeout(() => {
            iframe.contentWindow.focus();
            iframe.contentWindow.print();

            // Remove iframe after printing
            setTimeout(() => {
                document.body.removeChild(iframe);
            }, 1000);
        }, 300);
    };
}
