<form action="/handleUpload" method="post" enctype="multipart/form-data">
    <label for="fileInput">
        <span class="icon">⬆️📁</span>
        <span><strong>Click to choose</strong> or drag & drop</span>
        <span class="sub">JPG, PNG, WEBP, GIF · max 5 MB</span>
    </label>
    <input type="file" id="fileInput" name="file" accept="image/png, image/jpeg, image/webp, image/gif">
    <button type="submit" id="uploadButton">Upload</button>
</form>