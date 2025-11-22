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
  },"La contraseña debe tener entre 8 y 15 caracteres, al menos un número, una minúscula y una mayúscula");

  $.validator.addMethod('regexcalendario', function(value, element, param) 
  {
    return this.optional(element) || value.match(param);
  },"Escribe la fecha con el formato dd-mm-aaaa");

  $.validator.addMethod('regexcorreo', function(value, element, param) 
  {
    return this.optional(element) || value.match(param);
  },"Ingrese un correo electrónico valido");


  
  $("#frm_habilitar_citas").validate({
    rules: {
      fecha: {
        required: true,  
        regexcalendario: /^(?:3[01]|[12][0-9]|0?[1-9])([-])(0?[1-9]|1[1-2])\1\d{4}$/     
      },
    },
    messages: {
      fecha: {
        required: "Seleccione una fecha",        
      },
    },
  });

  $("#frm_agregar_citas").validate({
    rules: {
      fecha: {
        required: true,
        regexcalendario: /^(?:3[01]|[12][0-9]|0?[1-9])([-])(0?[1-9]|1[1-2])\1\d{4}$/
      },
      hora: {
        required: true,
      },
      usuario: {
        required: true,
      },
    },

    messages: {
      fecha: {
        required: "Seleccione una fecha",
      },
      hora: {
        required: "Seleccione una hora",
      },
      usuario: {
        required: "Seleccione un Usuario",
      },
    },
  });

  $("#frm_editar_citas").validate({
    rules: {
      fecha: {
        required: true,
        regexcalendario: /^(?:3[01]|[12][0-9]|0?[1-9])([-])(0?[1-9]|1[1-2])\1\d{4}$/
      },
      hora: {
        required: true,
      },
    },

    messages: {
      fecha: {
        required: "Seleccione una fecha",
      },
      hora: {
        required: "Seleccione una hora",
      },   
 
    },
  });

  $("#frm_registro_usuarios").validate({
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


  $("#frm_editar_usuario").validate({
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

  $("#frm_editar_contraseña_usuario").validate({
    rules: {
      contraseña: {
        required: true,
        regexpass: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)([A-Za-z\d$@$!%*?&]|[^ ]){8,15}$/

      },
      contraseña2: {
        required: true,
        equalTo: "#e_pass"
        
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






  $("#frm_registro_revisador").validate({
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
    },

    messages: {
      usuario: {
        required: "Ingrese un Usuario",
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
    },
  });


  $("#frm_editar_contraseña_revisador").validate({
    rules: {
      contraseña: {
        required: true,
        regexpass: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)([A-Za-z\d$@$!%*?&]|[^ ]){8,15}$/

      },
      contraseña2: {
        required: true,
        equalTo: "#e_pass"
        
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



  $("#frm_editar_contraseña").validate({
    rules: {
      pass: {
        required: true,
        regexpass: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)([A-Za-z\d$@$!%*?&]|[^ ]){8,15}$/

      },
    },

    messages: {
      pass: {
        required: "Ingrese una Contraseña",
      },

    },
  });


  $("#frm_editar_configuracion").validate({
    rules: {
      semana: {
        required: true,
      },
      intervalo: {
        required: true,
      },
      inicio: {
        required: true,
      },
      fin: {
        required: true,
      }, 
    },

    messages: {
      semana: {
        required: "Seleccione una Semana",
      },
      intervalo: {
        required: "Seleccione un Intervalo",
      },
      inicio: {
        required: "Elija una Hora de Inicio",
      },
      fin: {
        required: "Elija una Hora de Fin",
      },
    },
  });

  $("#frm_reporte").validate({
    rules: {
      fecha: {
        required: true,
        regexcalendario: /^(?:3[01]|[12][0-9]|0?[1-9])([-])(0?[1-9]|1[1-2])\1\d{4}$/
      },
    },

    messages: {
      fecha: {
        required: "Seleccione una fecha",
      },  
 
    },
  });


});
