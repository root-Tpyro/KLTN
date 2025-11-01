<div id="chat-toggle" onclick="toggleChatbox(true)">
    <i class="fas fa-comment-dots"></i>
    <span id="chat-badge" style="display: none;">1</span>

    <!-- Hạt cầu vồng bay -->
    <span class="particle" style="--i:0; --clr:#ff1744"></span>
    <span class="particle" style="--i:1; --clr:#ff9100"></span>
    <span class="particle" style="--i:2; --clr:#ffee00"></span>
    <span class="particle" style="--i:3; --clr:#00e676"></span>
    <span class="particle" style="--i:4; --clr:#2979ff"></span>
    <span class="particle" style="--i:5; --clr:#d500f9"></span>
</div>

<!-- Nút đóng chat -->

<div id="chat-close" onclick="toggleChatbox(false)">
    <i class=" fas fa-times"></i>
    <span class="particle" style="--i:0; --clr:#ff1744; --x:0.2; --y:0.8;"></span>
    <span class="particle" style="--i:1; --clr:#ffea00; --x:0.9; --y:0.3;"></span>
    <span class="particle" style="--i:2; --clr:#00e5ff; --x:0.1; --y:0.4;"></span>
    <span class="particle" style="--i:3; --clr:#76ff03; --x:0.8; --y:0.9;"></span>
    <span class="particle" style="--i:4; --clr:#d500f9; --x:0.5; --y:0.2;"></span>
    <!-- thêm bao nhiêu hạt tùy -->
</div>

<!-- Hộp chat -->
<div id="chat-box">
    <div class="chat-header">
        <div class="chat-title">
            <i class="fas fa-headset"></i>
            Hỗ Trợ Trực Tuyến
        </div>
        <div class="chat-status">
            <span class="dot-online"></span> Online
        </div>
    </div>

    <div id="chat-body">
        <ul id="messages"></ul>
    </div>

    <div class="chat-input">
        <input id="m" placeholder="Nhập tin nhắn...">
        <div class="chat-actions">

            <button class="icon"><i class="fas fa-image"></i></button>
            <button class="icon send" id="sendBtn"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>
</div>

<!-- CSS -->
<style>
    #chat-toggle {
        position: fixed;
        bottom: 24px;
        right: 24px;
        width: 64px;
        height: 64px;
        background: linear-gradient(135deg, #00c853, #00b248, #009624);
        background-size: 200% 200%;
        animation: gradientShift 2s ease infinite,
            glowPulse 2s ease-in-out infinite,
            bubblePulse 2.5s ease-in-out infinite,
            slight-shake 2s infinite ease-in-out;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
        font-size: 28px;
        cursor: pointer;
        z-index: 10000;
        box-shadow:
            0 4px 12px rgba(0, 200, 83, 0.3),
            0 0 8px rgba(0, 200, 83, 0.2),
            inset 0 0 6px rgba(255, 255, 255, 0.15);
        transition: all 0.3s ease-in-out;
        overflow: hidden;
    }

    #chat-toggle:hover {
        transform: scale(1.15) rotate(2deg);
        box-shadow:
            0 12px 30px rgba(0, 255, 135, 0.6),
            0 0 25px #00e676,
            0 0 15px rgba(0, 255, 135, 0.3);
        filter: brightness(1.1);
    }

    #chat-toggle::before {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(0, 255, 135, 0.2) 20%, transparent 70%);
        animation: spinGlow 6s linear infinite;
        z-index: 0;
    }

    /* KEYFRAMES */
    @keyframes glowPulse {
        0% {
            box-shadow: 0 0 0 0 rgba(0, 255, 135, 0.2), 0 0 0 0 rgba(0, 255, 135, 0.1);
        }

        50% {
            box-shadow: 0 0 0 10px rgba(0, 255, 135, 0), 0 0 0 20px rgba(0, 255, 135, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(0, 255, 135, 0), 0 0 0 0 rgba(0, 255, 135, 0);
        }
    }

    @keyframes spinGlow {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    @keyframes gradientShift {
        0% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }

        100% {
            background-position: 0% 50%;
        }
    }

    @keyframes bubblePulse {
        0% {
            box-shadow: 0 0 0 0 rgba(0, 255, 135, 0.4), 0 0 0 0 rgba(0, 255, 135, 0.4);
        }

        50% {
            box-shadow: 0 0 0 12px rgba(0, 255, 135, 0), 0 0 0 24px rgba(0, 255, 135, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(0, 255, 135, 0), 0 0 0 0 rgba(0, 255, 135, 0);
        }
    }

    @keyframes slight-shake {
        0% {
            transform: translate(0, 0);
        }

        25% {
            transform: translate(1px, -1px);
        }

        50% {
            transform: translate(-1px, 1px);
        }

        75% {
            transform: translate(1px, 1px);
        }

        100% {
            transform: translate(0, 0);
        }
    }



    #chat-close {
        position: fixed;
        bottom: 24px;
        right: 24px;
        width: 64px;
        height: 64px;
        background: linear-gradient(135deg, #f44336, #e53935, #d32f2f);
        background-size: 200% 200%;
        border-radius: 50%;
        display: none;
        justify-content: center;
        align-items: center;
        color: white;
        font-size: 26px;
        cursor: pointer;
        z-index: 10000;
        box-shadow:
            0 4px 12px rgba(244, 67, 54, 0.3),
            0 0 8px rgba(244, 67, 54, 0.2),
            inset 0 0 6px rgba(255, 255, 255, 0.15);
        transition: all 0.3s ease-in-out;
        overflow: visible;
        /* để hạt bay ra */
        animation: gradientShiftRed 2s ease infinite,
            glowPulseRed 2s ease-in-out infinite,
            bubblePulseRed 2.5s ease-in-out infinite;

    }

    #chat-close:hover {

        box-shadow:
            0 12px 30px rgba(255, 80, 80, 0.6),
            0 0 25px #ff5252,
            0 0 15px rgba(255, 80, 80, 0.3);
        filter: brightness(1.1);
    }

    /* Hạt cầu vồng quanh nút đóng */
    #chat-close .particle {
        position: absolute;
        width: 6px;
        height: 6px;
        background: var(--clr);
        border-radius: 50%;
        box-shadow: 0 0 8px var(--clr), 0 0 15px var(--clr);
        pointer-events: none;
        opacity: 0;
        animation: burstParticle 2.5s ease-out infinite;
        animation-delay: calc(var(--i) * 0.3s);
    }

    @keyframes burstParticle {
        0% {
            transform: translate(0, 0) scale(1);
            opacity: 1;
        }

        70% {
            transform: translate(calc((var(--x, 1) - 0.5) * 80px),
                    calc((var(--y, 1) - 0.5) * 80px)) scale(0.8);
            opacity: 0.7;
        }

        100% {
            transform: translate(calc((var(--x, 1) - 0.5) * 120px),
                    calc((var(--y, 1) - 0.5) * 120px)) scale(0.3);
            opacity: 0;
        }
    }


    /* Red gradient shift + glow */
    @keyframes gradientShiftRed {
        0% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }

        100% {
            background-position: 0% 50%;
        }
    }

    @keyframes glowPulseRed {
        0% {
            box-shadow: 0 0 0 0 rgba(255, 80, 80, 0.2);
        }

        50% {
            box-shadow: 0 0 0 10px rgba(255, 80, 80, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(255, 80, 80, 0);
        }
    }

    @keyframes bubblePulseRed {
        0% {
            box-shadow: 0 0 0 0 rgba(255, 80, 80, 0.4);
        }

        50% {
            box-shadow: 0 0 0 12px rgba(255, 80, 80, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(255, 80, 80, 0);
        }
    }



    #chat-body {
        scroll-behavior: smooth;
    }




    #chat-badge {
        position: absolute;
        top: 6px;
        right: 6px;
        background: red;
        color: white;
        font-size: 12px;
        border-radius: 50%;
        padding: 2px 6px;
    }

    #chat-box {
        position: fixed;
        bottom: 90px;
        right: 20px;
        width: 360px;
        max-height: 500px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        z-index: 9999;

        /* Ẩn mặc định với animation */
        opacity: 0;
        transform: translateY(20px);
        pointer-events: none;
        /* Ngăn click khi ẩn */
        transition: opacity 0.35s ease, transform 0.35s ease;
    }

    /* Khi mở */
    #chat-box.show {
        opacity: 1;
        transform: translateY(0);
        pointer-events: auto;
    }


    @keyframes glowBox {
        0% {
            box-shadow: 0 0 10px rgba(0, 255, 135, 0.2);
        }

        50% {
            box-shadow: 0 0 20px rgba(0, 255, 135, 0.4);
        }

        100% {
            box-shadow: 0 0 10px rgba(0, 255, 135, 0.2);
        }
    }

    #chat-box {
        animation: glowBox 2s ease-in-out infinite;
        box-shadow:
            0 0 20px rgba(0, 255, 135, 0.2),
            0 0 30px rgba(0, 255, 135, 0.1),
            0 8px 24px rgba(0, 0, 0, 0.2);
    }


    .chat-header {
        background: linear-gradient(to right, #00c853, #007e33);
        color: white;
        padding: 12px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }


    .chat-title {
        font-weight: bold;
        font-size: 16px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .chat-status {
        font-size: 13px;
    }

    .dot-online {
        width: 8px;
        height: 8px;
        background: #4CAF50;
        display: inline-block;
        border-radius: 50%;
        margin-right: 5px;
    }

    #chat-body {
        height: 280px;
        overflow-y: auto;
        padding: 10px;
        background: #f9f9f9;
    }

    #messages {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    #messages li {
        background: #e1f5fe;
        padding: 8px 12px;
        margin-bottom: 10px;
        border-radius: 15px;
        max-width: 80%;
        word-break: break-word;
    }

    .chat-input {
        display: flex;
        align-items: center;
        padding: 10px;
        border-top: 1px solid #ccc;
        background: #fff;
    }

    #messages {
        display: flex;
        flex-direction: column;
    }

    #messages li {
        position: relative;
        padding: 10px 14px;
        margin-bottom: 10px;
        border-radius: 16px;
        max-width: 75%;
        word-break: break-word;
        font-size: 14px;
        display: inline-block;
    }

    #messages li.user {
        background: linear-gradient(to right, #00c853, #007e33);
        /* xanh đậm → xanh đậm hơn */
        color: white;
        align-self: flex-end;
        border-radius: 16px 16px 0px 16px;
        margin-left: auto;
        position: relative;
        box-shadow: 0 2px 6px rgba(0, 128, 0, 0.25);
    }

    #messages li.admin {
        background: #f1f1f1;
        color: #222;
        align-self: flex-start;
        border-radius: 16px 16px 16px 0px;
        margin-right: auto;
        position: relative;
        font-weight: 500;
    }

    #messages li.admin .meta {
        font-size: 11px;
        color: rgba(0, 0, 0, 0.5);
        /* xám mờ, dễ đọc */
        margin-top: 4px;
        display: block;
        text-align: left;
        font-weight: 400;
    }

    #messages .meta {
        font-size: 10px;
        color: rgba(255, 255, 255, 0.4);

        /* trắng mờ hơn nữa */
        margin-top: 4px;
        display: block;
        text-align: right;
        font-weight: 300;
    }


    .chat-input input {
        flex: 1;
        border: 1px solid #ccc;
        border-radius: 20px;
        padding: 8px 14px;
        outline: none;
        font-size: 14px;
    }

    .chat-actions {
        display: flex;
        gap: 8px;
        margin-right: auto;
        /* ← giúp đẩy chúng ra khỏi mép phải */
    }


    .chat-actions .icon {
        background: none;
        border: none;
        cursor: pointer;
        font-size: 18px;
        color: #666;
    }

    .chat-actions .send {
        color: #2196F3;
    }

    .chat-actions .send:hover {
        color: #1976D2;
    }

    #chat-toggle {
        position: fixed;
        bottom: 24px;
        right: 24px;
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: linear-gradient(135deg, #00c853, #009624);
        color: white;
        font-size: 28px;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
        overflow: visible;
        /* Quan trọng: để hạt bay ra không bị cắt */
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    }

    #chat-toggle .particle {
        position: absolute;
        width: 6px;
        height: 6px;
        background: var(--clr);
        border-radius: 50%;
        box-shadow: 0 0 8px var(--clr), 0 0 15px var(--clr);
        animation: floatParticle 3s linear infinite;
        animation-delay: calc(var(--i) * 0.3s);
        /* giãn delay cho tự nhiên */
        transform-origin: center;
        pointer-events: none;
        /* để không block click */
    }

    @keyframes floatParticle {
        0% {
            transform: rotate(calc(var(--i) * 60deg)) translate(0px) scale(1);
            opacity: 1;
        }

        50% {
            transform: rotate(calc(var(--i) * 60deg)) translate(40px) scale(1.3);
            opacity: 0.9;
        }

        100% {
            transform: rotate(calc(var(--i) * 60deg)) translate(80px) scale(0.5);
            opacity: 0;
        }
    }
</style>


<!-- JS -->
<script src="http://localhost:3000/socket.io/socket.io.js"></script>
<script>
    function toggleChatbox(show) {
        console.log("🟢 toggleChatbox called, show =", show);

        const chatBox = document.getElementById('chat-box');
        const toggleBtn = document.getElementById('chat-toggle');
        const closeBtn = document.getElementById('chat-close');
        const badge = document.getElementById('chat-badge');
        const chatBody = document.getElementById('chat-body');

        console.log({
            chatBox,
            toggleBtn,
            closeBtn,
            badge,
            chatBody
        });

        if (show) {
            console.log("🟢 Opening chat box...");
            chatBox.classList.add('show');
            toggleBtn.style.display = 'none';
            closeBtn.style.display = 'flex';
            if (badge) badge.style.display = 'none';
            setTimeout(() => {
                chatBody.scrollTo({
                    top: chatBody.scrollHeight,
                    behavior: 'smooth'
                });
            }, 100);
        } else {
            console.log("🔴 Closing chat box...");
            chatBox.classList.remove('show');
            toggleBtn.style.display = 'flex';
            closeBtn.style.display = 'none';
        }
    }





    (async () => {
        const res = await fetch("http://localhost/MediaMart/api/get-session.php", {
            credentials: "include"
        });
        const data = await res.json();




        function setCookie(name, value, days) {
            const d = new Date();
            d.setTime(d.getTime() + (days * 24 * 60 * 60 * 1000));
            const expires = "expires=" + d.toUTCString();
            document.cookie = name + "=" + value + ";" + expires + ";path=/";
        }

        function getCookie(name) {
            const cname = name + "=";
            const decodedCookie = decodeURIComponent(document.cookie);
            const ca = decodedCookie.split(';');
            for (let i = 0; i < ca.length; i++) {

                let c = ca[i].trim();
                if (c.indexOf(cname) === 0) {
                    return c.substring(cname.length, c.length);
                }
            }
            return "";
        }

        // Lấy guest_id từ localStorage trước
        // Lấy guest_id từ localStorage trước
        let guest_id = localStorage.getItem("guest_id");

        if (!guest_id) {
            const resGuest = await fetch("http://localhost/MediaMart/api/get-guest-id.php");
            const dataGuest = await resGuest.json();
            guest_id = dataGuest.guest_id;
            localStorage.setItem("guest_id", guest_id); // lưu vĩnh viễn
        }





        const name = data.name ? data.name : guest_id;

        const user_id = data.id || null;

        // --- login/logout xử lý ---
        // --- login/logout xử lý ---
        if (user_id) {
            // ✅ Nếu login → xoá cookie + xoá localStorage
            document.cookie = "guest_id=; path=/; expires=Thu, 01 Jan 1970 00:00:00 UTC;";

        } else {
            // ✅ Nếu chưa login → set lại cookie từ localStorage
            setCookie("guest_id", guest_id, 30);
        }



        const socket = io("http://localhost:3000");

        socket.on("connect", () => {
            socket.emit("identify", {
                name: name,
                user_id: user_id || null,
                guest_id: user_id ? null : guest_id, // ✅ login thì không gửi guest_id
                is_admin: false
            });
        });

        const params = new URLSearchParams();
        if (user_id) {
            params.append("user_id", user_id);
        } else {
            params.append("guest_id", guest_id);
        }

        fetch("http://localhost/MediaMart/api/get-chat-history.php?" + params.toString(), {
                credentials: "include"
            })
            .then(res => res.json())
            .then(history => {
                history.forEach(msg => {
                    const li = document.createElement("li");
                    li.className = msg.is_admin ? "admin" : "user";

                    const metaText = !msg.is_admin ?
                        (msg.seen == 1 ? 'đã xem' : 'đã gửi') :
                        '';

                    li.innerHTML = `
        <div>${msg.message}</div>
        <div class="meta">
          ${formatTime(msg.created_at)} 
          ${metaText ? `<span style="margin-left:4px;">${metaText}</span>` : ''}
        </div>
      `;
                    messages.appendChild(li);
                });

                // ✅ cuộn xuống cuối chat
                const chatBody = document.getElementById('chat-body');
                setTimeout(() => {
                    chatBody.scrollTop = chatBody.scrollHeight;
                }, 100);
            });




        const messages = document.getElementById('messages');
        const input = document.getElementById('m');
        const sendBtn = document.getElementById('sendBtn');
        const badge = document.getElementById('chat-badge');

        socket.on('chat message', function(msg) {
            const li = document.createElement("li");
            li.className = msg.is_admin ? "admin" : "user";

            const metaText = !msg.is_admin ? 'đã gửi' : '';

            li.innerHTML = `
    <div>${msg.message}</div>
    <span class="meta">${formatTime(msg.created_at)} ${metaText ? `<span class="status">· ${metaText}</span>` : ''}</span>
  `;
            messages.appendChild(li);



            document.getElementById('chat-body').scrollTop = document.getElementById('chat-body').scrollHeight;


            if (document.getElementById('chat-box').style.display === 'none') {
                badge.style.display = 'block';
            }
        });
        socket.on('seen', function() {
            const allMessages = document.querySelectorAll('#messages li.user .meta .status');

            for (let i = allMessages.length - 1; i >= 0; i--) {
                const statusSpan = allMessages[i];
                if (statusSpan && statusSpan.innerText.includes("đã gửi")) {
                    statusSpan.innerText = "đã xem";
                    break;
                }
            }
        });

        function send() {
            const text = input.value.trim();
            if (text !== "") {
                const msg = {
                    name: name,
                    message: text,
                    user_id: user_id || null,
                    guest_id: user_id ? null : guest_id
                };
                socket.emit('chat message', msg);
                input.value = '';
            }
        }

        sendBtn.addEventListener('click', send);
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') send();
        });
    })();

    function formatTime(str) {
        const d = new Date(str);
        return d.toLocaleTimeString([], {
            hour: '2-digit',
            minute: '2-digit'
        });
    }
</script>