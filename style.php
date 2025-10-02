<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f4f4;
        margin: 0;
        padding: 0;
    }
    header {
        background: #333;
        padding: 10px;
        color: white;
         box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }
    header a {
        color: white;
        margin-right: 15px;
        text-decoration: none;
        transition: color 0.3s ease, transform 0.3s ease;
    }
    header a:hover {
        color: #ffcc00;
        transform: scale(1.1);
    }
    .container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 80vh;
        animation: fadeIn 0.6s ease-in-out;
    }
    .card {
        background: white;
        padding: 20px 30px;
        border-radius: 10px;
        box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
        max-width: 400px;
        width: 100%;
        text-align: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0px 8px 20px rgba(0,0,0,0.2);
    }
    .card h1 {
    font-family: sapi_windows_vt100_support; 
    font-size: 50px;   
    font-weight: bold;
    color: #333;
    margin-bottom: 15px;
    transition: transform 0.3s ease, color 0.3s ease;
}

.card h1:hover {
    transform: scale(1.05);
    color: #555; 
}

    input, button {
        display: block;
        margin: 10px auto;
        padding: 10px;
        width: 90%;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    button {
        background: #333;
        color: white;
        cursor: pointer;
        border: none;
         margin: 10px auto;
        padding: 10px;
        width: 90%;
        border-radius: 5px;
        font-weight: bold;
        transition: background 0.3s ease, transform 0.2s ease;
    }
    button:hover {
        background: #555;
        transform: scale(1.05);
    }
    .message {
        color: red;
        margin-bottom: 10px;
        font-weight: bold;
        animation: fadeIn 0.6s ease-in-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
