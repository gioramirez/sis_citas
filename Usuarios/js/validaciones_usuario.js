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
  },"La contraseña debe tener entre 8 y 15 caracteres, al menos un número,un caracter especial, una minúscula y una mayúscula");

  $.validator.addMethod('regexcalendario', function(value, element, param) 
  {
    return this.optional(element) || value.match(param);
  },"Escribe la fecha con el formato dd-mm-aaaa");



  $("#frm_agregar_citas").validate({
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

  $("#frm_editar_informacion").validate({
    rules: {
      telefono: {
        required: true,
      },
    },
    messages: {
      telefono: {
        required: "Ingrese su telefono",
      },
    },
  });


  $("#frm_editar_contraseña").validate({
    rules: {
      contraseña: {
        required: true,
        regexpass: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[$@$!%*?&])([A-Za-z\d$@$!%*?&]|[^ ]){8,15}$/
      },
    },

    messages: {
      contraseña: {
        required: "Ingrese una Contraseña",
      },

    },
  });


 


});
