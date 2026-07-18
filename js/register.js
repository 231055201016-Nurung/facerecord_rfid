let descriptors = [];

Promise.all([
    faceapi.nets.tinyFaceDetector.loadFromUri('models'),
    faceapi.nets.faceLandmark68Net.loadFromUri('models'),
    faceapi.nets.faceRecognitionNet.loadFromUri('models')
]).then(startCamera);

function startCamera() {

    console.log("✅ Model berhasil dimuat");

    const video = document.querySelector("video");

    setInterval(async () => {

        if (!video) return;

        const detection = await faceapi
            .detectSingleFace(
                video,
                new faceapi.TinyFaceDetectorOptions({
                    inputSize: 416,
                    scoreThreshold: 0.5
                })
            )
            .withFaceLandmarks()
            .withFaceDescriptor();

        if (!detection) {
            console.log("❌ Tidak ada wajah");
            return;
        }

        // simpan maksimal 20 descriptor
        if (descriptors.length < 20) {

            descriptors.push(
                Array.from(detection.descriptor)
            );

            console.log(
                "Descriptor ke-",
                descriptors.length
            );

            // setelah 20 descriptor baru simpan ke hidden input
            if (descriptors.length == 20) {

                document.getElementById("descriptor").value =
                    JSON.stringify(descriptors);

                console.log("✅ 20 descriptor siap disimpan");

                alert("Wajah berhasil direkam.\nSekarang klik SIMPAN.");
            }
        }

    },300);

}