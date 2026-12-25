from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import Select
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
import time

# Initialize Chrome
driver = webdriver.Chrome()

try:
    # 1. Login Process
    driver.get("http://localhost/CampusKart/users/login")
    driver.maximize_window()
    wait = WebDriverWait(driver, 15)

    # Updated credentials
    # Using NAME "username" or "email" depending on your HTML login form
    login_field = wait.until(EC.presence_of_element_located((By.NAME, "username")))
    login_field.send_keys("admin@campuskart.aiub")
    
    password_field = driver.find_element(By.NAME, "password")
    password_field.send_keys("123456")
    
    driver.find_element(By.CLASS_NAME, "login-btn").click()

    # 2. Navigate to Create Admin Page
    # Waiting for the dashboard to load then finding the Create Admin card
    create_admin_card = wait.until(EC.element_to_be_clickable(
        (By.XPATH, "//h3[contains(text(), 'Create Admin')]")
    ))
    create_admin_card.click()

    # 3. Fill out the "Create New Admin Account" Form
    admin_name = "New Admin User"
    wait.until(EC.presence_of_element_located((By.NAME, "full_name"))).send_keys(admin_name)
    
    driver.find_element(By.NAME, "email").send_keys("testadmin@campuskart.aiub")
    driver.find_element(By.NAME, "mobile").send_keys("01700000000")
    
    driver.find_element(By.NAME, "student_id").send_keys("23-00000-1")
    driver.find_element(By.NAME, "batch").send_keys("23-1")
    
    # Department Selection
    dept_select = Select(driver.find_element(By.NAME, "department"))
    dept_select.select_by_visible_text("CSE")
    
    # Gender Selection
    gender_select = Select(driver.find_element(By.NAME, "gender"))
    gender_select.select_by_visible_text("Male")
    
    # Password Fields
    driver.find_element(By.NAME, "password").send_keys("Admin123")
    driver.find_element(By.NAME, "confirm_password").send_keys("Admin123")
    
    # Security Answer
    driver.find_element(By.NAME, "security_answer").send_keys("Sample Answer")

    # 4. Click Create Admin Button
    # Uses XPATH to find button by text
    submit_btn = driver.find_element(By.XPATH, "//button[contains(text(), 'Create Admin')]")
    submit_btn.click()

    # 5. Verification
    # This checks if the new admin name appears on the following page (likely a list or success message)
    print("Verifying registration...")
    wait.until(EC.presence_of_element_located(
        (By.XPATH, f"//*[contains(text(), '{admin_name}')] | //*[contains(text(), 'success')]")
    ))
    
    print("Success: Admin account created and verified.")
    time.sleep(3)

except Exception as e:
    print(f"Test encountered an error: {e}")

finally:
    driver.quit()