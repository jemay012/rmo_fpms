<?php

class FacultyTable {
    private $conn;

    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }

    public function fetchTable($tableName) {
        $stmt = $this->conn->prepare("
            SELECT j.*, u.faculty_first_name, u.faculty_middle_name, u.faculty_last_name
            FROM " . $tableName . " AS j
            JOIN faculty_users AS u ON j.faculty_uid = u.faculty_uid
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function displayTable($tableName) {
        $results = $this->fetchTable($tableName);
      switch($tableName){
        case 'faculty_publications_journalArticles':
        if ($results) {
            foreach ($results as $row) {
                echo '
                <tr>
                    <td>' . htmlspecialchars($row["id"], ENT_QUOTES, 'UTF-8') . '</td>
                    <td>' . htmlspecialchars($row["faculty_uid"], ENT_QUOTES, 'UTF-8') . '</td>
                    <td><a href="../test.php?id='.$row['faculty_uid'].'" target="_blank">' . htmlspecialchars($row["faculty_first_name"] . " " . $row['faculty_middle_name'] ." ".$row['faculty_last_name'], ENT_QUOTES, 'UTF-8') . '</a></td>
                    <td>' . htmlspecialchars($row["research_title"], ENT_QUOTES, 'UTF-8') . '</td>
                    <td>
                        <a target="_blank" rel="noopener noreferrer" href="' . htmlspecialchars($row["journal_publication_link"], ENT_QUOTES, 'UTF-8') . '">Link</a>
                    </td>
                    <td>' . htmlspecialchars($row["year_published"], ENT_QUOTES, 'UTF-8') . '</td>
                    <td class="no-print">
                        <div class="table-actions">
                            <a data-toggle="modal" data-target="#editModal" href="#" 
                            data-id="' . htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') . '" 
                            data-title="' . htmlspecialchars($row['research_title'], ENT_QUOTES, 'UTF-8') . '" 
                            data-url="' . htmlspecialchars($row['journal_publication_link'], ENT_QUOTES, 'UTF-8') . '" 
                            data-year="' . htmlspecialchars($row['year_published'], ENT_QUOTES, 'UTF-8') . '"
                            class="edit-btn">
                            <i class="icon-copy dw dw-edit2"></i>
                            </a>
                            <a href="#" data-id="' . $row['id'] . '" class="delete-btn" data-color="#e95959">
                                <i class="icon-copy dw dw-delete-3"></i>
                            </a>
                        </div>
                    </td>
                </tr>';
            }
        } else {
            // No results found for the current faculty_uid
            echo '<tr><td colspan="6">No publications found.</td></tr>';
        }
        break;
        
        case 'faculty_publications_book':
            if ($results) {
                foreach ($results as $row) {
                    echo '
                    <tr>
                        <td>' . htmlspecialchars($row["id"], ENT_QUOTES, 'UTF-8') . '</td>
                        <td>' . htmlspecialchars($row["faculty_uid"], ENT_QUOTES, 'UTF-8') . '</td>
                        <td><a href="../test.php?id='.$row['faculty_uid'].'" target="_blank">' . htmlspecialchars($row["faculty_first_name"] . " " . $row['faculty_middle_name'] . " " . $row['faculty_last_name'], ENT_QUOTES, 'UTF-8') . '</a></td>
                        <td>' . htmlspecialchars($row["book_title"], ENT_QUOTES, 'UTF-8') . '</a></td>
                        <td>' . htmlspecialchars($row["publisher_name"], ENT_QUOTES, 'UTF-8') . '</td>
                        <td>' . htmlspecialchars($row["year_published"], ENT_QUOTES, 'UTF-8') . '</td>
                        <td class="no-print">
                            <div class="table-actions">
                                <a data-toggle="modal" data-target="#editModal" href="#" 
                                data-id="' . htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') . '" 
                                data-title="' . htmlspecialchars($row['book_title'], ENT_QUOTES, 'UTF-8') . '" 
                                data-year="' . htmlspecialchars($row['year_published'], ENT_QUOTES, 'UTF-8') . '" 
                                data-publisher="' . htmlspecialchars($row['publisher_name'], ENT_QUOTES, 'UTF-8') . '"
                                class="edit-btn">
                                <i class="icon-copy dw dw-edit2"></i>
                                </a>
                                <a href="#" data-id="' . $row['id'] . '" class="delete-btn" data-color="#e95959">
                                    <i class="icon-copy dw dw-delete-3"></i>
                                </a>
                            </div>
                        </td>
                    </tr>';
                }
            } else {
                // No results found for the current faculty_uid
                echo '<tr><td colspan="6">No found.</td></tr>';
            }
            break;

            case 'faculty_publications_bookchapter':
                if ($results) {
                    foreach ($results as $row) {
                        echo '
                        <tr>
                            <td>' . htmlspecialchars($row["id"], ENT_QUOTES, 'UTF-8') . '</td>
                            <td>' . htmlspecialchars($row["faculty_uid"], ENT_QUOTES, 'UTF-8') . '</td>
                            <td><a href="../test.php?id='.$row['faculty_uid'].'" target="_blank">' . htmlspecialchars($row["faculty_first_name"] . " " . $row['faculty_middle_name'] . " " . $row['faculty_last_name'], ENT_QUOTES, 'UTF-8') . '</a></td>
                            <td>' . htmlspecialchars($row["book_title"], ENT_QUOTES, 'UTF-8') . '</td>
                            <td>' . htmlspecialchars($row["chapter_title"], ENT_QUOTES, 'UTF-8') . '</td>
                            <td>' . htmlspecialchars($row["year_published"], ENT_QUOTES, 'UTF-8') . '</td>  
                            <td>' . htmlspecialchars($row["publisher_name"], ENT_QUOTES, 'UTF-8') . '</td>
                            <td class="no-print">
                                <div class="table-actions">
                                    <a data-toggle="modal" data-target="#editModal" href="#" 
                                    data-id="' . htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') . '" 
                                    data-book-title="' . htmlspecialchars($row['book_title'], ENT_QUOTES, 'UTF-8') . '" 
                                    data-publisher-name="' . htmlspecialchars($row['publisher_name'], ENT_QUOTES, 'UTF-8') . '" 
                                    data-chapter-title="' . htmlspecialchars($row['chapter_title'], ENT_QUOTES, 'UTF-8') . '" 
                                    data-year="' . htmlspecialchars($row['year_published'], ENT_QUOTES, 'UTF-8') . '"
                                    class="edit-btn">
                                    <i class="icon-copy dw dw-edit2"></i>
                                    </a>
                                    <a href="#" data-id="' . $row['id'] . '" class="delete-btn" data-color="#e95959">
                                        <i class="icon-copy dw dw-delete-3"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>';
                    }
                    
                } else {
                    // No results found for the current faculty_uid
                    echo '<tr><td colspan="6">No found.</td></tr>';
                }
                break;

                case 'faculty_intellectualproperty':
                    if ($results) {
                        foreach ($results as $row) {
                            echo '
                            <tr>
                                <td>' . htmlspecialchars($row["id"], ENT_QUOTES, 'UTF-8') . '</td>
                                <td>' . htmlspecialchars($row["faculty_uid"], ENT_QUOTES, 'UTF-8') . '</td>
                                <td><a href="../test.php?id='.$row['faculty_uid'].'" target="_blank">' . htmlspecialchars($row["faculty_first_name"] . " " . $row['faculty_middle_name'] . " " . $row['faculty_last_name'], ENT_QUOTES, 'UTF-8') . '</a></td>
                                <td>' . htmlspecialchars($row["research_output_title"], ENT_QUOTES, 'UTF-8') . '</td>
                                <td>' . htmlspecialchars($row["intellectualProperty_type"], ENT_QUOTES, 'UTF-8') . '</td>
                                <td>' . htmlspecialchars($row["issuance_year"], ENT_QUOTES, 'UTF-8') . '</td>
                                <td class="no-print">
                                    <div class="table-actions">
                                        <a data-toggle="modal" data-target="#editModal" href="#" 
                                        data-id="' . htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') . '" 
                                        data-research-output-title="' . htmlspecialchars($row['research_output_title'], ENT_QUOTES, 'UTF-8') . '" 
                                        data-intellectual-property-type="' . htmlspecialchars($row['intellectualProperty_type'], ENT_QUOTES, 'UTF-8') . '" 
                                        data-issuance-year="' . htmlspecialchars($row['issuance_year'], ENT_QUOTES, 'UTF-8') . '"
                                        class="edit-btn">
                                        <i class="icon-copy dw dw-edit2"></i>
                                        </a>
                                        <a href="#" data-id="' . $row['id'] . '" class="delete-btn" data-color="#e95959">
                                            <i class="icon-copy dw dw-delete-3"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>';
                        }
                        
                        
                    } else {
                        // No results found for the current faculty_uid
                        echo '<tr><td colspan="6">No found.</td></tr>';
                    }
                    break;

                    case 'faculty_creativeworks':
                        if ($results) {
                            foreach ($results as $row) {
                                echo '
                                <tr>
                                    <td>' . htmlspecialchars($row["id"], ENT_QUOTES, 'UTF-8') . '</td>
                                    <td>' . htmlspecialchars($row["faculty_uid"], ENT_QUOTES, 'UTF-8') . '</td>
                                    <td><a href="../test.php?id='.$row['faculty_uid'].'" target="_blank">' . htmlspecialchars($row["faculty_first_name"] . " " . $row['faculty_middle_name'] . " " . $row['faculty_last_name'], ENT_QUOTES, 'UTF-8') . '</a></td>
                                    <td>' . htmlspecialchars($row["creativeWork_title"], ENT_QUOTES, 'UTF-8') . '</td>
                                    <td>' . htmlspecialchars($row["creativeWork_type"], ENT_QUOTES, 'UTF-8') . '</td>
                                    <td>' . htmlspecialchars($row["year_completed"], ENT_QUOTES, 'UTF-8') . '</td>
                                    <td class="no-print">
                                        <div class="table-actions">
                                            <a data-toggle="modal" data-target="#editModal" href="#" 
                                            data-id="' . htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') . '" 
                                            data-creative-work-title="' . htmlspecialchars($row['creativeWork_title'], ENT_QUOTES, 'UTF-8') . '" 
                                            data-creative-work-type="' . htmlspecialchars($row['creativeWork_type'], ENT_QUOTES, 'UTF-8') . '" 
                                            data-year-completed="' . htmlspecialchars($row['year_completed'], ENT_QUOTES, 'UTF-8') . '"
                                            class="edit-btn">
                                            <i class="icon-copy dw dw-edit2"></i>
                                            </a>
                                            <a href="#" data-id="' . $row['id'] . '" class="delete-btn" data-color="#e95959">
                                                <i class="icon-copy dw dw-delete-3"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>';
                            }
                            
                        } else {
                            // No results found for the current faculty_uid
                            echo '<tr><td colspan="6">No found.</td></tr>';
                        }
                        break;

                        case 'faculty_professionalactivities_publicationroles':
                            if ($results) {
                                foreach ($results as $row) {
                                    echo '
                                    <tr>
                                        <td>' . htmlspecialchars($row["id"], ENT_QUOTES, 'UTF-8') . '</td>
                                        <td>' . htmlspecialchars($row["faculty_uid"], ENT_QUOTES, 'UTF-8') . '</td>
                                        <td><a href="../test.php?id='.$row['faculty_uid'].'" target="_blank">' . htmlspecialchars($row["faculty_first_name"] . " " . $row['faculty_middle_name'] . " " . $row['faculty_last_name'], ENT_QUOTES, 'UTF-8') . '</a></td>
                                        <td>' . htmlspecialchars($row["journalPublications_title"], ENT_QUOTES, 'UTF-8') . '</td>
                                        <td>' . htmlspecialchars($row["journalPublications_type"], ENT_QUOTES, 'UTF-8') . '</td>
                                        <td>' . htmlspecialchars($row["journalPublications_role"], ENT_QUOTES, 'UTF-8') . '</td>
                                        <td class="no-print">
                                            <div class="table-actions">
                                                <a data-toggle="modal" data-target="#editModal" href="#" 
                                                data-id="' . htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') . '" 
                                                data-journal-publications-title="' . htmlspecialchars($row['journalPublications_title'], ENT_QUOTES, 'UTF-8') . '" 
                                                data-journal-publications-type="' . htmlspecialchars($row['journalPublications_type'], ENT_QUOTES, 'UTF-8') . '" 
                                                data-journal-publications-role="' . htmlspecialchars($row['journalPublications_role'], ENT_QUOTES, 'UTF-8') . '"
                                                class="edit-btn">
                                                <i class="icon-copy dw dw-edit2"></i>
                                                </a>
                                                <a href="#" data-id="' . $row['id'] . '" class="delete-btn" data-color="#e95959">
                                                    <i class="icon-copy dw dw-delete-3"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>';
                                }
                                
                                
                            } else {
                                // No results found for the current faculty_uid
                                echo '<tr><td colspan="6">No found.</td></tr>';
                            }
                            break;
                            case 'faculty_professionalactivities_advisoryroles':
                                if ($results) {
                                    foreach ($results as $row) {
                                        echo '
                                        <tr>
                                            <td>' . htmlspecialchars($row["id"], ENT_QUOTES, 'UTF-8') . '</td>
                                            <td>' . htmlspecialchars($row["faculty_uid"], ENT_QUOTES, 'UTF-8') . '</td>
                                            <td><a href="../test.php?id='.$row['faculty_uid'].'" target="_blank">' . htmlspecialchars($row["faculty_first_name"] . " " . $row['faculty_middle_name'] . " " . $row['faculty_last_name'], ENT_QUOTES, 'UTF-8') . '</a></td>
                                            <td>' . htmlspecialchars($row["nameofpartner"], ENT_QUOTES, 'UTF-8') . '</td>
                                           
                                            <td class="no-print">
                                                <div class="table-actions">
                                                    <a data-toggle="modal" data-target="#editModal" href="#" 
                                                    data-id="' . htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') . '" 
                                                    data-nameofpartner="' . htmlspecialchars($row['nameofpartner'], ENT_QUOTES, 'UTF-8') . '" 
        
                                                    class="edit-btn">
                                                    <i class="icon-copy dw dw-edit2"></i>
                                                    </a>
                                                    <a href="#" data-id="' . $row['id'] . '" class="delete-btn" data-color="#e95959">
                                                        <i class="icon-copy dw dw-delete-3"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>';
                                    }
                                    
                                    
                                } else {
                                    // No results found for the current faculty_uid
                                    echo '<tr><td colspan="6">No found.</td></tr>';
                                }
                                break;

                                case 'faculty_awardsrecognitions':
                                    if ($results) {
                                        foreach ($results as $row) {
                                            echo '
                                            <tr>
                                                <td>' . htmlspecialchars($row["id"], ENT_QUOTES, 'UTF-8') . '</td>
                                                <td>' . htmlspecialchars($row["faculty_uid"], ENT_QUOTES, 'UTF-8') . '</td>
                                                <td><a href="../test.php?id='.$row['faculty_uid'].'" target="_blank">' . htmlspecialchars($row["faculty_first_name"] . " " . $row['faculty_middle_name'] . " " . $row['faculty_last_name'], ENT_QUOTES, 'UTF-8') . '</a></td>
                                                <td>' . htmlspecialchars($row["award_title"], ENT_QUOTES, 'UTF-8') . '</td>
                                                <td>' . htmlspecialchars($row["award_type"], ENT_QUOTES, 'UTF-8') . '</td>
                                                <td>' . htmlspecialchars($row["organizerConferringBody"], ENT_QUOTES, 'UTF-8') . '</td>
                                                <td>' . htmlspecialchars($row["year_received"], ENT_QUOTES, 'UTF-8') . '</td>
                                                <td class="no-print">
                                                    <div class="table-actions">
                                                        <a data-toggle="modal" data-target="#editModal" href="#" 
                                                        data-id="' . htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') . '" 
                                                        data-award-title="' . htmlspecialchars($row['award_title'], ENT_QUOTES, 'UTF-8') . '" 
                                                        data-award-type="' . htmlspecialchars($row['award_type'], ENT_QUOTES, 'UTF-8') . '" 
                                                        data-organizer="' . htmlspecialchars($row['organizerConferringBody'], ENT_QUOTES, 'UTF-8') . '" 
                                                        data-year-received="' . htmlspecialchars($row['year_received'], ENT_QUOTES, 'UTF-8') . '"
                                                        class="edit-btn">
                                                        <i class="icon-copy dw dw-edit2"></i>
                                                        </a>
                                                        <a href="#" data-id="' . $row['id'] . '" class="delete-btn" data-color="#e95959">
                                                            <i class="icon-copy dw dw-delete-3"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>';
                                        }
                                        
                                    } else {
                                        // No results found for the current faculty_uid
                                        echo '<tr><td colspan="6">No found.</td></tr>';
                                    }
                                    break;

    }
}
}

?>