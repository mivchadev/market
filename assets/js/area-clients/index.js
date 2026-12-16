!(function() {
    const form = $('#form');
    const data = $('#form').data();
    const buttonChange = $('#change');
    const buttonSubmit = $('#submit');
    const buttonSubmitSvg = $('#submit').childs(0);
    const containerInputs = $('#container-inputs');

    var FORM_SUCCESS = false;

    const changeData = (value) => data.type = value;

    const createContainerInput = (children) => $.elem('div', {children});
    const createLabel = (id, title) => $.elem('label').text(title).attr('for', id);
    const createInput = (id, type, placeholder) => $.elem('input', {
        type,
        name: id,
        id,
        placeholder
    }).on("keyup", eventValidationInputs)
    .on("focus", eventValidationInputs)
    .on("blur", eventValidationInputs)
    .on("click", eventValidationInputs)
    .on("change", eventValidationInputs);
    
    const createItemInput = (id, type, title, placeholder) => {
        let content = createContainerInput([
            createLabel(id, title),
            createInput(id, type, placeholder)
        ]);

        if(type === 'password') {
            const input = content.query('input');
            input.appendAfter(
                $.elem('button', { type: 'button' })
                .add('show-pass')
                .text('Mostrar')
                .on('click', function() {
                    const $this = $(this);
                    
                    $this.text() == 'Mostrar'
                    ? $this.text('Ocultar')
                    : $this.text('Mostrar');

                    input.toggleAttr('type', 'text', 'password');
                })
            )
        }

        return content;
    };

    buttonSubmit.get().disabled = true;

    const contentInputs = (children) => $.elem('div', {children}).add('inp-content');
    const TEXT_INFORM = 'Al momento de registrarte aceptas nuestros términos, condiciones y cookies.';
    
    const DATA_TYPE_CONTENT = {
        register: {
            type: 'register',
            title: 'Registro',
            createInputs: () => [
                createItemInput(
                    'name', 'text', 
                    'Nombre', 
                    'Ingresar nombre completo'
                ),
                createItemInput(
                    'email', 'text', 
                    'Correo', 
                    'Ingresar tu correo electrónico'
                ),
                createItemInput(
                    'phone', 'text', 
                    'Teléfono', 
                    'Ingresar tu número de teléfono'
                ),
                createItemInput(
                    'pass', 'password', 
                    'Contraseña', 
                    'Ingresar una contraseña'
                )
            ],
            html: '¿Ya tienes una cuenta? <span>Iniciar Sesión</span>',
            buttonText: 'Registrarse'
        },
        login: {
            type: 'login',
            title: 'Inicio Sesión',
            createInputs: () => [
                createItemInput(
                    'email', 'text',
                    'Correo',
                    'Ingresar correo electrónico'
                ),
                createItemInput(
                    'pass', 'password',
                    'Contraseña',
                    'Ingresar contraseña'
                ),
            ],
            html: '¿No tienes una cuenta? <span>Regístrate</span>',
            buttonText: 'Ingresar'
        }
    };

    const elemTextInform = $.elem('p').text(TEXT_INFORM);

    const NAME_LOCAL = 'type-form';
    const LOCAL_GET = $.local.get(NAME_LOCAL);
    const INITIAL_TYPE = DATA_TYPE_CONTENT[LOCAL_GET] ? LOCAL_GET : 'login';

    changeFormType(DATA_TYPE_CONTENT[INITIAL_TYPE]);

    buttonChange.on('click', function() {
        const nextType = data.type === 'login' ? 'register' : 'login';
        $.local.set(NAME_LOCAL, nextType);
        changeFormType(DATA_TYPE_CONTENT[nextType]);
    });

    const sendMessage = (text) => {
        const parent = buttonSubmit.osp();
        let span = $.elem('span')
        .add('msg')
        .text(text);
        if(parent.query('span.msg')) {
            parent.removeChild(parent.query('span.msg'));
        }
        buttonSubmit.appendAfter(span);
        
        setTimeout(()=> {
            if(parent.query('span.msg')) {
                parent.removeChild(parent.query('span.msg'));
            }
        }, 5000);
    };

    buttonSubmit.on('click', function() {
        const TYPE = data.type;
        const formData = JSON.parse($.form('form'));
        formData.type = TYPE;
        const message = JSON.stringify(formData);

        if(FORM_SUCCESS) {
            buttonSubmit.get().disabled = true;
            $.ajax('/use/access', {
                method: 'POST',
                contentType: 'application/json',
                ready: function() {
                    const resp = this.response.trim();
                    if(resp === 'success') {
                        $.href('/panel-cliente');
                    } else {
                        buttonSubmit.get().disabled = false;
                        sendMessage(((typeof resp == 'string' && resp != '') ? resp : '¡Ha ocurrido un error, vuelve a intentar!'));
                    }
                },
                send: message
            });
        }
    });

    const demoAccessBtn = document.getElementById('demo-access-btn');
    if (demoAccessBtn) {
        demoAccessBtn.addEventListener('click', function() {
            demoAccessBtn.disabled = true;
            $.ajax('/use/access', {
                method: 'POST',
                contentType: 'application/json',
                ready: function() {
                    const resp = this.response.trim();
                    if (resp === 'success') {
                        $.href('/panel-cliente');
                    } else {
                        demoAccessBtn.disabled = false;
                        sendMessage(((typeof resp == 'string' && resp != '') ? resp : 'No se pudo abrir el acceso demo.'));
                    }
                },
                send: JSON.stringify({ type: 'demo_access' })
            });
        });
    }

    function changeFormType({ 
        type, 
        title, 
        createInputs, 
        html, 
        buttonText 
    }) {
        FORM_SUCCESS = false;
        buttonSubmit.get().disabled = true;
        containerInputs.html('');
        const CONTENT_INPUTS = contentInputs(createInputs());

        $('#title').text(title);
        changeData(type);
        containerInputs.child(CONTENT_INPUTS);
        
        type === 'login'
        ? (form.query('p') && form.removeChild(elemTextInform))
        : containerInputs.appendAfter(elemTextInform);

        buttonChange.html(html);
        
        buttonSubmit
        .html(buttonText)
        .child(buttonSubmitSvg);
    }
    

    function eventValidationInputs() {
        const info = validateInput(this);
        const itemsInputs = $('div#container-inputs input');
        var success = 0;
      
        itemsInputs.each(function () {
            if (this.className.includes("check")) {
                success++;
            }
        });
        
        const allValid = info.success && success === itemsInputs.getLength();

        FORM_SUCCESS = allValid;
        buttonSubmit.get().disabled = !allValid;
    }

    function validateInput(input) {

        const $input = $(input);

        var success = false;

        const inputTypeRegExp = {
            name: {
              RegExp: /^([a-zA-ZÑñÁáÉéÍíÓóÚúÜü\s]{3,60})+$/,
              error: "Nombre ingresado inválido. Ejemplo: Jorge Vera",
            },
            email: {
              RegExp: /^\w+([.-_+]?\w+)*@\w+([.-]?\w+)*(\.\w{2,10})+$/,
              error: "Correo electrónico ingresado inválido.",
            },
            phone: {
              RegExp: /^([0-9]{5,14})$/,
              error: "Número de Teléfono inválido. Ejemplo: 34612345678",
            },
            pass: {
              RegExp: /^.{8,200}$/,
              error: "La contraseña debe tener al menos 8 caracteres.",
            },
        };

        const ERROR_SPAN = $.elem('span').add('error-text');

        const VERIFY_VISIVILITY_SPAN = () => $input.osp().query(`#${INPUT_NAME} ~ span.error-text`);

        const msg_error = (error) => {

            success = false;

            let span = ERROR_SPAN.text(error);

            $input.add('error').remove('check');
            
            const getSpan = VERIFY_VISIVILITY_SPAN();

            if(getSpan) {
                $input.osp().removeChild(getSpan);
            }
            $input.appendAfter(span);

        };

        const INPUT_VALUE = input.value.replace(/^\s{0,}/, '');

        input.value = INPUT_VALUE;

        const INPUT_NAME = input.id;

        const GET_USE = inputTypeRegExp[INPUT_NAME];

        const isEmpty = !INPUT_VALUE.replace(/\s/g, '');

        if(isEmpty) {
            msg_error('¡Completa el campo vacío!');
        } else if(GET_USE.RegExp.test(INPUT_VALUE)) {
            success = true;
            $input.remove('error').add('check');
            if(VERIFY_VISIVILITY_SPAN()) {
                $input.osp().removeChild(VERIFY_VISIVILITY_SPAN());
            }
        } else {
            msg_error(GET_USE.error);
        }
        return {success};
    }
})()