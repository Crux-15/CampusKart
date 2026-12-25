from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import Select
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
import time

# Initialize Chrome
driver = webdriver.Chrome()

try:
    # 1. Open the registration page
    driver.get("http://localhost/CampusKart/users/register")
    driver.maximize_window()
    
    # Wait for the page to load
    wait = WebDriverWait(driver, 10)

    # 2. Fill fields based on your exact HTML 'name' attributes
    # Full Name (name="fullname")
    wait.until(EC.presence_of_element_located((By.NAME, "fullname"))).send_keys("Sadman Sakib")
    
    # Email (name="email")
    driver.find_element(By.NAME, "email").send_keys("sadman@aiub.edu")
    
    # Student ID (name="student_id")
    driver.find_element(By.NAME, "student_id").send_keys("22-46000-1")
    
    # Mobile Number (name="mobile")
    driver.find_element(By.NAME, "mobile").send_keys("01712345678")
    
    # Department Dropdown (name="department")
    dept_select = Select(driver.find_element(By.NAME, "department"))
    dept_select.select_by_value("CSE")
    
    # Batch / Semester (name="batch")
    driver.find_element(By.NAME, "batch").send_keys("22-1")
    
    # Gender Radio (name="gender")
    # Finding the Male radio button specifically
    driver.find_element(By.XPATH, "//input[@name='gender'][@value='Male']").click()
    
    # Security Answer (name="security_answer")
    driver.find_element(By.NAME, "security_answer").send_keys("The Adventure of Sherlock Holmes")
    
    # Passwords (name="password" and name="confirm_password")
    driver.find_element(By.NAME, "password").send_keys("Admin123")
    driver.find_element(By.NAME, "confirm_password").send_keys("Admin123")
    
    # 3. Submit the form
    # Your button has class "signup-btn" and type "submit"
    register_button = driver.find_element(By.CLASS_NAME, "signup-btn")
    register_button.click()
    
    print("Registration submitted successfully!")
    
    # Wait to observe the result (e.g., redirect to login or error message)
    time.sleep(5)

except Exception as e:
    print(f"Test failed with error: {e}")

finally:
    driver.quit()