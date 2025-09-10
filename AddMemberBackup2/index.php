<?php
// Database connection
$pdo = new PDO('mysql:host=localhost;dbname=Uday', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Fetch members from database
function fetchMembers($parentId = null, $level = 0, $pdo) {
    if (is_null($parentId)) {
        $stmt = $pdo->prepare("SELECT * FROM Members WHERE ParentId IS NULL");
        $stmt->execute();
    } else {
        $stmt = $pdo->prepare("SELECT * FROM Members WHERE ParentId = ?");
        $stmt->execute([$parentId]);
    }
    $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if ($members) {
        echo "<ul>";
        foreach ($members as $member) {
            echo "<li data-id=\"" . $member['Id'] . "\">" . htmlspecialchars($member['Name']);
            fetchMembers($member['Id'], $level + 1, $pdo);
            echo "</li>";
        }
        echo "</ul>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Member List</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-modal/jquery.modal.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jquery-modal/jquery.modal.min.css" />
</head>
<body>
    <h1>Members</h1>
    <?php fetchMembers(null, 0, $pdo); ?>
    <button id="addMemberBtn">Add Member</button>

    <!-- Add Member Modal -->
    <div id="addMemberModal" class="modal">
        <form id="addMemberForm">
            <label for="parent">Parent:</label>
            <select id="parent" name="parent">
                <option value="null">None</option>
                <?php
                $stmt = $pdo->query("SELECT * FROM Members");
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<option value=\"" . $row['Id'] . "\">" . htmlspecialchars($row['Name']) . "</option>";
                }
                ?>
            </select><br>
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required><br>
            <button type="submit" id="saveChangesBtn">Save Changes</button>
            <button type="button" id="cancelBtn">Cancel</button>
        </form>
    </div>

    <script>
        $(document).ready(function() {
            $('#addMemberBtn').click(function() {
                $('#addMemberModal').modal();
            });

            $('#addMemberForm').on('submit', function(e) {
                e.preventDefault();
                var name = $('#name').val();
                if (name.trim() === '') {
                    alert('Please enter the name.');
                    return;
                }
                var parent = $('#parent').val();
                if (parent === "null") parent = null;
                $.ajax({
                    type: 'POST',
                    url: 'add_member.php',
                    data: { name: name, parent: parent },
                    success: function(response) {
                        var newMember = JSON.parse(response);
                        if (newMember.parentId == null) {
                            $('body').append('<ul><li data-id="' + newMember.id + '">' + newMember.name + '</li></ul>');
                        } else {
                            $('li').each(function() {
                                if ($(this).data('id') == newMember.parentId) {
                                    $(this).append('<ul><li data-id="' + newMember.id + '">' + newMember.name + '</li></ul>');
                                }
                            });
                        }
                        $.modal.close();
                    }
                });
            });

            $('#cancelBtn').click(function() {
                $.modal.close();
            });
        });
    </script>
</body>
</html>
