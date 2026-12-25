import os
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
    wait = WebDriverWait(driver, 10)

    wait.until(EC.presence_of_element_located((By.NAME, "username"))).send_keys("23-50636-1@aiub.edu")
    driver.find_element(By.NAME, "password").send_keys("123456")
    driver.find_element(By.CLASS_NAME, "login-btn").click()

    # 2. Navigate to Sell Page
    # Clicking the '+ Sell' button from the dashboard
    sell_nav_btn = wait.until(EC.element_to_be_clickable((By.XPATH, "//a[contains(text(), '+ Sell')]")))
    sell_nav_btn.click()

    # 3. Fill Item Details
    # Product Title
    wait.until(EC.presence_of_element_located((By.NAME, "title"))).send_keys("Engineering Calculator")
    
    # Price
    driver.find_element(By.NAME, "price").send_keys("1500")
    
    # Category Dropdown
    category_dropdown = Select(driver.find_element(By.NAME, "category"))
    category_dropdown.select_by_visible_text("Electronics")
    
    # Condition Radio Button (Used - Like New)
    driver.find_element(By.XPATH, "//input[@value='Used (Like New)']").click()
    
    # Description
    driver.find_element(By.NAME, "description").send_keys("Hardly used for one semester. Perfect condition for CSE students.")

    # 4. Upload Photo
    # In HTML, even if it looks like a box, there is usually a hidden input type='file'
    image_path = r"C:\Users\Acer\Downloads\imagetosell.jpg" # Ensure the extension is correct (.jpg/.png)
    
    # Check if file exists before trying to upload
    if os.path.exists(image_path):
        file_input = driver.find_element(By.XPATH, "//input[@type='file']")
        file_input.send_keys(image_path)
    else:
        print(f"Error: Image not found at {image_path}")

    # 5. Submit the Request
    time.sleep(1) # Small pause to let the image "load" in the UI
    sell_now_btn = driver.find_element(By.XPATH, "//button[contains(text(), 'Sell Now')]")
    sell_now_btn.click()

    print("Success: Product sell request created!")
    time.sleep(5)

except Exception as e:
    print(f"Test failed. Error: {e}")

finally:
    driver.quit()