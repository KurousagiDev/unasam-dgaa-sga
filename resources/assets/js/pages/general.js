Vue.http.headers.common['X-CSRF-TOKEN'] = $('#token').attr('value');
Vue.config.devtools = true;
Vue.config.debug = true


Vue.mixin({
    methods: {
        notify: function ($type, $title, $text) {
            $.niftyNoty({
                type: $type,
                container: "floating",
                title: $title,
                message: $text,
                closeBtn: true,
                timer: 3000
            });
        }
    }
});

Vue.directive('ajax', {
    params: ['complete'],

    bind: function () {
        this.el.addEventListener(
            'submit', this.onSubmit.bind(this)
        );
    },

    onSubmit: function (e) {
        e.preventDefault();
        var correct = this.vm.submit();

        if (correct) {
            var requestType = this.getRequestType();
            this.vm
                .$http[requestType](this.el.action, this.vm.$data)
                .then(this.onComplete.bind(this))
                .catch(this.onError.bind(this));
        }
    },

    onComplete: function () {
        if (this.params.complete) {
            $.niftyNoty({
                type: "success",
                container: "floating",
                title: 'Correcto',
                message: this.params.complete,
                closeBtn: true,
                timer: 4000
            });
        }
        this.vm.reset();
    },

    onError: function (response) {

        for (var firsterror in response.data) break;

        $.niftyNoty({
            type: "danger",
            container: "floating",
            title: "Error!",
            message: response.data[firsterror],
            closeBtn: true,
            timer: 4000
        });
        this.vm.error();
    },

    getRequestType: function () {
        var method = this.el.querySelector('input[name="_method"]');
        return (method ? method.value : this.el.method).toLowerCase();
    }
});
