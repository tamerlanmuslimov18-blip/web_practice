document.addEventListener('DOMContentLoaded', function () {
    
    const saveButton = document.getElementById('saveChangesBtn');
    const toastElement = document.getElementById('successToast');
    const bootstrapToast = new bootstrap.Toast(toastElement);
    saveButton.addEventListener('click', function () {
        bootstrapToast.show();
        console.log('Собственный обработчик: Toast успешно вызван по результату действия.');
    });
});
