var DropzoneExample = function () {
    var DropzoneDemos = function () {
        Dropzone.options.userSettingsAvatar = {
            headers: {
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
            },
            paramName: "file",
            maxFiles: 1,
            maxFilesize: 5,
            uploadMultiple: false,
            sending: function(file, xhr, formData) {
                formData.append("_csrf-frontend", document.querySelector('meta[name="csrf-token"]').getAttribute("content"));
            },
            accept: function(file, done) {
                done();
            }
        };
        Dropzone.options.singleFileUpload = {
            headers: {
            // Получите CSRF-токен из мета-тега
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
            },
            paramName: "file",
            maxFiles: 1,
            maxFilesize: 5,
            sending: function(file, xhr, formData) {
                // Добавьте CSRF-токен в объект formData
                formData.append("_csrf-frontend", document.querySelector('meta[name="csrf-token"]').getAttribute("content"));
            },
            accept: function(file, done) {
                if (file.name == "justinbieber.jpg") {
                    done("Naha, you don't.");
                } else {
                    done();
                }
            }
        };
        Dropzone.options.multiFileUpload = {
            paramName: "file",
            maxFiles: 10,
            maxFilesize: 10,
            accept: function(file, done) {
                if (file.name == "justinbieber.jpg") {
                    done("Naha, you don't.");
                } else {
                    done();
                }
            }
        };
        Dropzone.options.fileTypeValidation = {
            paramName: "file",
            maxFiles: 10,
            maxFilesize: 10,
            acceptedFiles: "image/*,application/pdf,.psd",
            accept: function(file, done) {
                if (file.name == "justinbieber.jpg") {
                    done("Naha, you don't.");
                } else {
                    done();
                }
            }
        };
    }
    return {
        init: function() {
            DropzoneDemos();
        }
    };
}();
DropzoneExample.init();