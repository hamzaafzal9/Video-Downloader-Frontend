document.addEventListener("DOMContentLoaded", () => {
    const videoInput = document.getElementById("videoUrl");
    const downloadBtn = document.querySelector("button");
    const resultDiv = document.getElementById("result");

    downloadBtn.addEventListener("click", async () => {
        const videoUrl = videoInput.value.trim();

        if (!videoUrl) {
            resultDiv.innerHTML = `<p class="message error">❌ Please enter a video URL first.</p>`;
            return;
        }

        resultDiv.innerHTML = `<p class="message info">⏳ Fetching video link, please wait...</p>`;

        try {
            // Use GET request to your PHP file
            const response = await fetch(`download.php?url=${encodeURIComponent(videoUrl)}`);
            const data = await response.json();

            if (data.success && data.video_url) {
                resultDiv.innerHTML = `
                    <p class="message success">✅ Video ready for download!</p>
                    <a class="download-btn" href="${data.video_url}" target="_blank">Download Video</a>
                `;
            } else {
                resultDiv.innerHTML = `<p class="message error">❌ ${data.error || "Could not fetch video link."}</p>`;
            }
        } catch (error) {
            console.error("Error:", error);
            resultDiv.innerHTML = `<p class="message error">❌ An error occurred. Please try again later.</p>`;
        }
    });
});
