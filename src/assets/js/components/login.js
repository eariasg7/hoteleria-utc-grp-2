$(function() {

    //********************************************* */
    //Aqui definicion de eventos

    $('#login-form').on('submit', login)
    $('#register-form').on('submit', userRegistration)

    //Final definicion de eventos
    //********************************************* */


    //************************************** */ 
    //A partir de aqui definicion de metodos
    //************************************** */

    function login(e) {
        e.preventDefault();
        const data = {
            email: $('#email').val(),
            password: $('#password').val(),
        }
        
       $.ajax({
            type: "post",
            url: "/hoteleria-utc-grp-2/api/auth/login",
            data: JSON.stringify(data),
            dataType: "json",
            success: function (response) {
                sessionStorage.setItem('sesion_usuario', JSON.stringify(response.usuario));
                window.location.href = './dashboard.php'
            },
            error: function (xhr, status, err) {
                errorData = JSON.parse(xhr.responseText)
                toggleMsg(errorData.error)
            }
        });
    }

    function userRegistration(e) {
        e.preventDefault();
        const data = {
            nombre: $('#reg-name').val(),
            usuario: $('#reg-email').val(),
            email: $('#reg-email').val(),
            contrasena: $('#reg-pass').val(),
        }
        $.ajax({
            type: 'post',
            url: '/hoteleria-utc-grp-2/api/auth/registrarse',
            data: JSON.stringify(data),
            dataType: "json",
            success: function (response) {
                console.log(response);
                sessionStorage.setItem('sesion_usuario', JSON.stringify(response.datos));
            },
            error: function (xhr, status, err) {
                console.error('Error:', xhr.status, xhr.responseText);
            }
        })
    }

    function toggleMsg(msg) {
        flashy.error(msg, {
            position: "bottom-center",
            duration: 5000,
            animation: "bounce"
        })
    }

})