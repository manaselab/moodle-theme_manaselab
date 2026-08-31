@theme @theme_manaselab
Feature: Sign in and sign up on the Manas E-Lab theme
  In order to join the platform from a phone or from a link
  As a visitor
  I need the sign-in pages in the visual system, with their context and their footer

  Background:
    Given the following config values are set as admin:
      | theme | manaselab |
    And the following "users" exist:
      | username | password  | firstname | lastname | email              |
      | member   | Member.12 | Aida      | Nurlan   | member@example.com |

  Scenario: The sign-in page carries the frame of the theme
    When I visit "/login/index.php"
    Then ".manaselab-login-header" "css_element" should exist
    And I should see "Back to the public site" in the ".manaselab-login-header" "css_element"
    And ".manaselab-login__form" "css_element" should exist
    And I should see "101236593" in the ".manaselab-footer" "css_element"
    And I should see "EACEA" in the ".manaselab-footer" "css_element"

  Scenario: The sign-in page explains what the platform is and offers registration
    Given the following config values are set as admin:
      | registerauth | email |
    When I visit "/login/index.php"
    Then I should see "No account yet?" in the ".manaselab-login-context" "css_element"
    And I should see "Registration is open to everyone" in the ".manaselab-login-context" "css_element"
    And "Create an account" "link" should exist in the ".manaselab-login-context" "css_element"

  Scenario: With registration closed the panel keeps its text and loses its action
    Given the following config values are set as admin:
      | registerauth |  |
    When I visit "/login/index.php"
    Then I should see "No account yet?" in the ".manaselab-login-context" "css_element"
    And ".manaselab-login-context__action" "css_element" should not exist

  Scenario: Wrong credentials are reported as a system message, not as raw text
    When I visit "/login/index.php"
    And I set the field "Username" to "member"
    And I set the field "Password" to "wrong-one"
    And I press "Log in"
    Then "#loginerrormessage" "css_element" should exist
    And ".manaselab-login__form #loginerrormessage" "css_element" should exist

  Scenario: Correct credentials sign the member in
    When I visit "/login/index.php"
    And I set the field "Username" to "member"
    And I set the field "Password" to "Member.12"
    And I press "Log in"
    Then ".manaselab-login-header" "css_element" should not exist
    And ".manaselab-footer--compact" "css_element" should exist

  Scenario: The sign-up form shows the password rules before anything is typed
    Given the following config values are set as admin:
      | registerauth | email |
    When I visit "/login/signup.php"
    Then "#fitem_id_passwordpolicyinfo" "css_element" should exist
    And I should see "Already have an account?" in the ".manaselab-login-context" "css_element"
    And "Log in" "link" should exist in the ".manaselab-login-context" "css_element"
    And I should see "101236593" in the ".manaselab-footer" "css_element"

  Scenario: Password recovery keeps the frame and leads back to the form
    When I visit "/login/forgot_password.php"
    Then ".manaselab-login__form" "css_element" should exist
    And I should see "Remembered your password?" in the ".manaselab-login-context" "css_element"
    And "Back to log in" "link" should exist in the ".manaselab-login-context" "css_element"
    And I should see "EACEA" in the ".manaselab-footer" "css_element"
