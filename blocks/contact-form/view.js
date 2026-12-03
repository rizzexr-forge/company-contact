document.querySelectorAll( '.cc-form' ).forEach( function ( form ) {
    const status = document.createElement( 'p' );
    form.appendChild( status );

    form.querySelectorAll( '[data-cmd]' ).forEach( function ( button ) {
        button.addEventListener( 'mousedown', function ( event ) {
            event.preventDefault();
            document.execCommand( button.dataset.cmd );
        } );
    } );

    form.addEventListener( 'submit', async function (event) {
        event.preventDefault();

        const data = Object.fromEntries( new FormData( form ) );
        data.message = form.querySelector( '.cc-message' ).innerHTML;
        status.textContent = form.dataset.sending;

        try {
            const response = await fetch( form.dataset.url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': form.dataset.nonce,
                },
                body: JSON.stringify( data ),
            } );
            const result = await response.json();
            status.textContent = result.success ? form.dataset.sent : result.message || form.dataset.failed;
        } catch ( error ) {
            status.textContent = form.dataset.error;
        }
    } );
} );