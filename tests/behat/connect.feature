@tool @tool_madlen
Feature: Connect Madlen
  In order to let teachers use Madlen
  As an admin
  I need to register Madlen as an external tool and activate it

  Scenario: The Connect Madlen page shows that Madlen is not connected yet
    Given I log in as "admin"
    When I navigate to "Plugins > Activity modules > External tool > Connect Madlen" in site administration
    Then I should see "Connect Madlen" in the "#region-main h2" "css_element"
    And I should see "Madlen is not connected to this site yet."
    And I should see "Registration link or invite code"

  Scenario: A link that is not a Madlen registration link is refused
    Given I log in as "admin"
    And I navigate to "Plugins > Activity modules > External tool > Connect Madlen" in site administration
    When I set the field "Registration link or invite code" to "https://tool.example.com/register?invite=abc123"
    And I press "Connect Madlen"
    Then I should see "This is not a Madlen registration link."
    And I should not see "Complete the steps below."

  @javascript
  Scenario: A registered Madlen tool is activated and shown in the activity chooser
    Given the following "tool_madlen > tool types" exist:
      | name       | domain           |
      | Madlen     | api.madlen.io    |
      | Other tool | tool.example.com |
    And I log in as "admin"
    When I navigate to "Plugins > Activity modules > External tool > Connect Madlen" in site administration
    Then I should see "Waiting for activation" in the ".tool_madlen-status .list-group-item" "css_element"
    And I should not see "Other tool"
    And I press "Activate and show in activity chooser"
    And I should see "Madlen is active. Teachers can now add it from the activity chooser."
    And I should see "Connected" in the ".tool_madlen-status .list-group-item" "css_element"
    And I should not see "Waiting for activation"
    And "Activate and show in activity chooser" "button" should not exist
