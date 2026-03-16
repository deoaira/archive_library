<?php foreach ($students as $student): ?>
            <tr>
              <td><?= htmlspecialchars($student['student_id']) ?></td>
              <td><?= htmlspecialchars($student['firstname']) ?></td>
              <td><?= htmlspecialchars($student['lastname']) ?></td>
              <td><?= htmlspecialchars($student['email']) ?></td>
              <td><?= htmlspecialchars($student['section']) ?></td>
              <td><label class="badge <?= ($student['status'] == 'inactive') ? 'bg-danger' : 'bg-success' ?>"><?= htmlspecialchars(ucfirst($student['status'])) ?></label></td>
              <td>
                <div class="dropdown">
                  <button class="btn btn-secondary btn-sm dropdown-toggle py-2" type="button" id="dropdownMenuSizeButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Action
                  </button>
                  <div class="dropdown-menu" aria-labelledby="dropdownMenuSizeButton3" style="">
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item text-info"
                      data-bs-toggle="modal"
                      data-bs-target="#editStudentModal"
                      data-id="<?= $student['student_id'] ?>"
                      data-firstname="<?= htmlspecialchars($student['firstname']) ?>"
                      data-lastname="<?= htmlspecialchars($student['lastname']) ?>"
                      data-email="<?= htmlspecialchars($student['email']) ?>"
                      data-section="<?= htmlspecialchars($student['section']) ?>"
                      data-status="<?= htmlspecialchars($student['status']) ?>"><i class="fa fa-edit"></i> Edit</a>
                    <a href="<?= BASE_URL ?>/students/delete/<?= $student['student_id'] ?>" class="dropdown-item text-danger" onclick="return confirm('Are you sure you want to delete this record?');"><i class="fa fa-trash"></i> Delete</a>
                  </div>
                </div>
              </td>

            </tr>
          <?php endforeach; ?>