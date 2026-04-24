<style>
            .video-grid {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 24px;
                padding: 20px 0;
            }
            .video-card { 
                transition: transform 0.3s; 
                background: var(--dark-secondary);
                border-radius: 12px;
                overflow: hidden;
            }
            .video-card:hover { transform: translateY(-5px); }
            .video-thumbnail {
                position: relative;
                display: block;
                overflow: hidden;
                aspect-ratio: 16/9;
                background: var(--dark-tertiary);
            }
            .video-thumbnail img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform 0.3s;
            }
            .video-thumbnail:hover img { transform: scale(1.05); }
            .video-duration {
                position: absolute;
                bottom: 8px;
                right: 8px;
                background: rgba(0,0,0,0.8);
                color: white;
                padding: 2px 6px;
                border-radius: 4px;
                font-size: 12px;
                font-weight: 500;
            }
            .video-info { 
                padding: 12px 8px; 
            }
            .video-title {
                font-size: 18px;
                font-weight: 600;
                margin-bottom: 6px;
                line-height: 1.4;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
            .video-title a {
                color: #fff;
                text-decoration: none;
            }
            .video-title a:hover { color: #ff0000; }
            .video-meta {
                font-size: 14px;
                color: #888;
            }
            .video-meta a {
                color: #888;
                text-decoration: none;
                display: block;
                margin-bottom: 4px;
            }
            .video-meta a:hover { color: #fff; }
            .video-meta span { margin: 0 3px; }
            .video-meta span::before { content: "•"; margin-right: 5px; }
        </style>
    </div>
</body>
</html>