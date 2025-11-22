$(document).ready(function () {

    $.validator.addMethod('regexnom', function(value, element, param) 
    {
      return this.optional(element) || value.match(param);
    },"No se permiten números, sólo Letras");
  
    $.validator.addMethod('regexusuario', function(value, element, param) 
    {
      return this.optional(element) || value.match(param);
    },"El usuario debe tener de 6 a 10 caracteres y debe contener al menos una mayuscula,minuscula y un número");
  
    $.validator.addMethod('regexpass', function(value, element, param) 
    {
      return this.optional(element) || value.match(param);
    },"La contraseña debe tener entre 8 y 15 caracteres, al menos un número,una minúscula y una mayúscula");

    $.validator.addMethod('regexcorreo', function(value, element, param) 
    {
      return this.optional(element) || value.match(param);
    },"Ingrese un correo electrónico valido");


    $("#frm_login").validate({
        rules: {
          usuario: {
            required: true,
          },
          contraseña: {
            required: true,
          },
        },
        messages: {
          usuario: {
            required: "Ingrese su Usuario",
          },
          contraseña: {
            required: "Ingrese su Contraseña",
          },
        },
      });


      $("#frm_registro_usuario").validate({
        onkeyup: true,
        rules: {
          usuario: {
            required: true,
            regexusuario: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z0-9\_]{6,10}$/
          },
          contraseña: {
            required: true,
            regexpass: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)([A-Za-z\d$@$!%*?&]|[^ ]){8,15}$/

            
          },
          contraseña2: {
            required: true,
            equalTo: "#pass"
            
          },      
          nombre: {
            required: true,
            regexnom: /^[a-zA-ZáéíóúàèìòùÀÈÌÒÙÁÉÍÓÚñÑüÜ ]+$/
          },
          apellido: {
            required: true,
            regexnom: /^[a-zA-ZáéíóúàèìòùÀÈÌÒÙÁÉÍÓÚñÑüÜ ]+$/
          },
          telefono: {
            required: true,
          },
          correo: {
            required: true,
            regexcorreo : /[a-zA-Z0-9_]+([.][a-zA-Z0-9_]+)*@[a-zA-Z0-9_]+([.][a-zA-Z0-9_]+)*[.][a-zA-Z]{2,5}/
          },
        },
    
        messages: {
          usuario: {
            required: "Ingrese un Usuario",
            maxlength: "Máximo 10 Caracteres",
            minlength: "Ingrese al menos 5 Caracteres"
          },
          contraseña: {
            required: "Ingrese una Contraseña",
          },
          contraseña2: {
            required: "Ingrese la Contraseña",
            equalTo: "Ambas contraseñas deben ser iguales."
          },
          nombre: {
            required: "Ingrese un Nombre",
          },
          apellido: {
            required: "Ingrese un Apeliido",
          },
          correo: {
            required: "Ingrese un Correo",
          },
        },
      });

      
      $("#frm_recuperar_contraseña").validate({
        rules: {
          correo: {
            required: true,
            regexcorreo : /[a-zA-Z0-9_]+([.][a-zA-Z0-9_]+)*@[a-zA-Z0-9_]+([.][a-zA-Z0-9_]+)*[.][a-zA-Z]{2,5}/
          },      
        },
    
        messages: {
          correo: {
            required: "Ingrese un Correo",
          },
        },
      });


      $("#frm_actualizar_contraseña").validate({
        rules: {
          contraseña: {
            required: true,
            regexpass: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)([A-Za-z\d$@$!%*?&]|[^ ]){8,15}$/

            
          },
          contraseña2: {
            required: true,
            equalTo: "#pass"
            
          },      
        },
    
        messages: {
          contraseña: {
            required: "Ingrese una Contraseña",
          },
          contraseña2: {
            required: "Ingrese la Contraseña",
            equalTo: "Ambas contraseñas deben ser iguales."
          },
        },
      });



});

