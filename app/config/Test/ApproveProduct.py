from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
import time

# Initialize Chrome
driver = webdriver.Chrome()

try:
    # 1. Open the Login Page
    driver.get("http://localhost/CampusKart/users/login")
    driver.maximize_window()
    wait = WebDriverWait(driver, 10)

    # 2. Admin Login (using name="username" from your login.php)
    username_field = wait.until(EC.presence_of_element_located((By.NAME, "username")))
    username_field.send_keys("admin@campuskart.aiub")
    driver.find_element(By.NAME, "password").send_keys("123456")
    driver.find_element(By.CLASS_NAME, "login-btn").click()

    # 3. Direct Navigation to Moderation Queue
    time.sleep(2)
    driver.get("http://localhost/CampusKart/admin/pending_products")

    # 4. Click the Approve Button
    approve_btn = wait.until(EC.element_to_be_clickable(
        (By.XPATH, "//button[contains(text(), 'Approve')] | //a[contains(text(), 'Approve')]")
    ))
    approve_btn.click()

    # 5. Handle the "Approve this ad?" Message Box (Alert)
    # We wait for the alert to appear and then click 'OK'
    wait.until(EC.alert_is_present())
    alert = driver.switch_to.alert
    print(f"Alert message caught: {alert.text}")
    alert.accept()  # This clicks 'OK'

    print("Success: Alert accepted and Product approved!")
    
    # Stay on the page for 5 seconds to verify the product is gone
    time.sleep(5)

except Exception as e:
    print(f"Test failed. Error: {e}")

finally:
    driver.quit()