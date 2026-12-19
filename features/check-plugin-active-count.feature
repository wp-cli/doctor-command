Feature: Check whether a high number of plugins are activated

  Scenario: Verify check description
    Given an empty directory

    When I run `wp doctor list --fields=name,description`
    Then STDOUT should be a table containing rows:
      | name                       | description                                                                    |
      | plugin-active-count        | Warns when there are greater than 80 plugins activated.                        |

  Scenario: Less than threshold plugins are active
    Given a WP install
    And I run `wp plugin activate --all`

    When I run `wp doctor check plugin-active-count`
    Then STDOUT should be a table containing rows:
      | name                | status  | message                                                   |
      | plugin-active-count | success | Number of active plugins (2) is less than threshold (80). |

  # WordPress Importer requirement.
  @require-wp-5.2
  Scenario: Greater than threshold plugins are active
    Given a WP install
    And a config.yml file:
      """
      plugin-active-count:
        class: WP_CLI\Doctor\Check\Plugin_Active_Count
        options:
          threshold_count: 3
      """
    And I run `wp plugin install debug-bar wordpress-importer`
    And I run `wp plugin activate --all`

    When I run `wp doctor check plugin-active-count --config=config.yml`
    Then STDOUT should be a table containing rows:
      | name                | status  | message                                             |
      | plugin-active-count | warning | Number of active plugins (4) exceeds threshold (3). |

  Scenario: Include network-enabled plugins in active plugin count
    Given a WP multisite installation
    And I run `wp plugin activate --network --all`

    When I run `wp doctor check plugin-active-count`
    Then STDOUT should be a table containing rows:
      | name                | status  | message                                                   |
      | plugin-active-count | success | Number of active plugins (2) is less than threshold (80). |

  Scenario: Report the exact threshold without a warning
    Given a WP install
    And a custom.yml file:
      """
      plugin-active-count:
        class: WP_CLI\Doctor\Check\Plugin_Active_Count
        options:
          threshold_count: 1
      """
    And I run `wp plugin activate hello`

    When I run `wp doctor check plugin-active-count --config=custom.yml`
    Then STDOUT should be a table containing rows:
      | name                | status  | message                                            |
      | plugin-active-count | success | Number of active plugins (1) equals threshold (1). |
