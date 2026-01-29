const $modelBtn = document.getElementById('create_model_button');
const $model = document.getElementsByClassName('model')
$modelBtn.addEventListener('click', () => {
    $model.style.display = 'block';
});