$(function() {


    document.getElementBy('#btnLogin')
    $('#btn').val()

    //definicion de eventos
    $('#login-form').on('submit', login)


    //definicion de metodos
    function login(e) {
        e.preventDefault();
        const data = {
            email: $('#email').val(),
            password: $('#password').val(),
        }
        console.log(data);
        
       /** $.ajax({
            type: "post",
            url: "/hoteleria-utc-grp-2/api/auth/login",
            data: JSON.stringify(data),
            dataType: "json",
            success: function (response) {
                console.log(response);
                sessionStorage.setItem('sesion_usuario', JSON.stringify(response));
            },
            error: function (xhr, status, err) {
                console.error('Error:', xhr.status, xhr.responseText);
            }
        });*/
    }
})