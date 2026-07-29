<style>
    .loader2 {
        border: 5px solid #f3f3f3;
        border-top: 5px solid #4e8966;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 2s linear infinite;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }
</style>
<div id="blocking-ui" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); z-index: 9999">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
        <center>
            <div class="loader2"></div>
            <p style="font-size:16px; color:#000000">Please Wait...</p>
        </center>
    </div>
</div>
