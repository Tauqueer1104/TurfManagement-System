document.addEventListener('DOMContentLoaded', () => {

    /*
    |--------------------------------------------------------------------------
    | Set Minimum Booking Date
    |--------------------------------------------------------------------------
    */

    const date = document.querySelector(
        'input[type=date]'
    );

    if (date) {
        date.min = new Date()
            .toISOString()
            .split('T')[0];
    }


    /*
    |--------------------------------------------------------------------------
    | Form Validation
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll('form')
        .forEach(form => {

            form.addEventListener('submit', event => {

                if (!form.checkValidity()) {

                    event.preventDefault();

                    form.reportValidity();
                }

            });

        });

});