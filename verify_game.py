from playwright.sync_api import sync_playwright

def run_cuj(page):
    page.goto("http://localhost:3000")
    page.wait_for_timeout(1000)

    # Enter username and click play
    page.fill("#username", "MasterPlayer")
    page.wait_for_timeout(500)
    page.click("#start-btn")
    page.wait_for_timeout(2000)

    # Move player using keyboard
    page.keyboard.down("KeyW")
    page.wait_for_timeout(1000)
    page.keyboard.up("KeyW")

    page.keyboard.down("KeyD")
    page.wait_for_timeout(1000)
    page.keyboard.up("KeyD")

    page.wait_for_timeout(2000)

    page.screenshot(path="/home/jules/verification/screenshots/verification.png")
    page.wait_for_timeout(1000)

if __name__ == "__main__":
    with sync_playwright() as p:
        browser = p.chromium.launch(headless=True)
        context = browser.new_context(
            record_video_dir="/home/jules/verification/videos"
        )
        page = context.new_page()
        try:
            run_cuj(page)
        finally:
            context.close()
            browser.close()
