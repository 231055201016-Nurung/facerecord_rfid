let descriptors = [];

Promise.all([
    faceapi.nets.tinyFaceDetector.loadFromUri('models'),
    faceapi.nets.faceLandmark68Net.loadFromUri('models'),
    faceapi.nets.faceRecognitionNet.loadFromUri('models')
]).then(startCamera);

function startCamera(){

    console.log("Model Face API berhasil dimuat");

    const tungguVideo = setInterval(function(){

        const video = document.querySelector("video");

        if(video){

            clearInterval(tungguVideo);

            mulaiDeteksi(video);

        }

    },500);

}

async function mulaiDeteksi(video){

    setInterval(async ()=>{

        const detection = await faceapi
        .detectSingleFace(
            video,
            new faceapi.TinyFaceDetectorOptions()
        )
        .withFaceLandmarks()
        .withFaceDescriptor();

        if(!detection){

            console.log("Belum ada wajah");

            return;

        }

        if(descriptors.length < 20){

            descriptors.push(
                Array.from(detection.descriptor)
            );

            console.log("Descriptor :", descriptors.length);

            if(descriptors.length == 20){

                document.getElementById("descriptor").value =
                JSON.stringify(descriptors);

                alert("20 Descriptor berhasil direkam.\nKlik tombol Update Descriptor.");

            }

        }

    },300);

}

document.querySelector("form").addEventListener("submit",function(e){

    if(descriptors.length<20){

        e.preventDefault();

        alert("Silakan rekam sampai mendapatkan 20 descriptor.");

    }

});