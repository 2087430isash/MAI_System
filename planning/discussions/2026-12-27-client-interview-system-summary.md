# CUGC Music Archives — The System As We Understand It

**Status:** Draft, for the Glee Club to confirm
**Date:** 2026-12-27
**Source:** Client interview, the official *A- CUGC Music Archives Master List* and the *Music Archives Tags* design

> This is our understanding of what the Glee Club needs. Please check each point and tell us what is
> wrong or missing. Nothing here is final until you confirm it.

---

## 1. What the System Is

- A **web-based e-library** for the Capitol University Glee Club Music Archives.
- It stores the **scanned scores** and prints tagged, numbered copies for members.
- It shows **who has which copy**, **which copies were lost or damaged**, **who lost them**, and
  **how much they owe**.

## 2. Who Uses It

| Account | What they do |
|---|---|
| **Conductor** | Approves prints, reprints, the member list and the member numbering. Creates the custodian's account. Adds new genres and boxes. |
| **Assistant Conductor** | **Same rights as the conductor.** |
| **Custodian** | An officer who is also a member. Manages the songs, the member list, prints, lost and damaged copies, and payments. **Cannot add genres or boxes.** |

- The **conductor and assistant conductor** are registered in the system.
- **Members do not log in.**
- **Signing in:**
  - email and password, with a **forgotten-password reset**
  - the **university edu.ph email is preferred**, but other emails are allowed

## 3. How the Music Is Organised

The system follows the structure of the official **Master List**. The paper Master List is **kept for
reference**, and from now on the system keeps its own list.

- **Sections:**
  - **A** Sacred
  - **B** Secular
  - **C** Commissioned
  - **D** Theory (practice pieces)
- A song belongs to **one section only**.
- Scores from **every section** can be released, and all are handled **the same way**: numbered copies,
  the same tag and the same penalty.
- Each section is divided into **Genres**, and each genre into **Boxes**:
  - Example: Section A, Genre 1 *Mass Songs*, Box 01 *Kyrie*, Box 02 *Gloria* … Box 18 *Taize*.
  - In some genres the boxes are languages. Example: Genre 2 *Marian Songs*, Box 01 *Latin*, Box 02 *English*.
- **Box numbers** start at **01 in each genre**.
- **Song numbers** start at **01 in each box** and **continue** (05, 06 …) as songs are added. The Glee
  Club decides each new song's number and enters it by hand.
- Only the **conductor or assistant conductor** can add a new genre or box.
- **Sections B, C and D** are set up in the system by the **conductor or assistant conductor**. They
  decide those sections' genres and boxes.
- "Number of Boxes" is left empty for now.

**For each song the system keeps:**

| Detail | Rule |
|---|---|
| Title | Plain text, without italics or superscripts. |
| Lyricist | Its own field. Left empty if not needed. |
| Composer | Its own field. Left empty if not needed. |
| Arranger | Its own field. Left empty if not needed. |
| Language | **Required.** Every song must have a language. See below. |
| Number of pages | **Recorded when the scan is uploaded.** Used for the penalty. |

**Language:**

- In a **language box**, the language is **filled in automatically** from the box. Example: a song in
  Marian Songs / English is English. This applies in Marian Songs, Sacred Music and Traditional-Spiritual.
- In other boxes, the **custodian chooses** the language for each song.
- *Amen* and *Alleluia* are **English** unless another language is shown.
- A song in more than one language is marked **Multilanguage**.
- The language is **taken as written** in the Master List.

## 4. The Library Code and Digital Tag

- Every copy has a code: **Section · Genre · Box · Song · Copy**.
  - Example: **A · 1 · 01 · 01 · 05** is copy 5 of *Lord Have Mercy*.
  - The genre is written as one digit, as in the Master List. Box, song and copy are written as two digits.
- The system **puts the tag on the printed copy itself**, in **colour**, on the **first page only**, using
  the existing *Music Archives Tags* design:
  - Glee Club logo
  - Section, Genre, Box, Song and Copy, already filled in
  - "This is a copy of the Capitol University Glee Club - Music Archives."
- **Where the tag goes:**
  - It is placed at the **top centre** by default.
  - Before printing, the custodian sees a **preview** and can **move the tag**, for example away from the
    title.
  - The chosen position is **saved for that song**, so every reprint puts the tag in the same place.

## 5. Scanned Scores and the Master Copy

- The Glee Club **scans and uploads** each score. All scores are already licensed.
- The paper originals **do not need to be tracked** in the system.
- The **master copy** is **tagged, with the COPY box empty**. It has no copy number.
- The master copy can be released to **other organisations**:
  - The line **"Courtesy of Capitol University Glee Club"** is added.
  - The release is **recorded**.
  - The system allows the copy to be either **kept** by them (the usual case) or **returned**.

## 6. Members and Copy Numbers

- Every semester, a **new member list** is entered with each member's **name** and **voice classification**.
  - The **conductor, assistant conductor or custodian** can **type the list in** (preferred) or
    **upload a file**.
  - Only the **conductor or assistant conductor** can **approve** the list.
- Numbers are **new each semester**, and the **system assigns them** in this order:

| Copy No. | Who | How they are added |
|---|---|---|
| 1 | Conductor | Set separately |
| 2 | Assistant Conductor | Set separately |
| 3 onward | Soprano 1 → Soprano 2 → Alto 1 → Alto 2 → Tenor 1 → Tenor 2 → Bass 1 → Bass 2 | From the member list, **alphabetical by name** within each part |
| After the last singer | Accompanist(s) | Typed in. The system suggests names already in the system. |
| After that | Members who join mid-semester | **Added at the end**, so no one else's number changes |

- *Example:* 4 in Soprano 1, 3 in Soprano 2 and 4 in Alto 1. Soprano 1 gets 3–6, Soprano 2 gets 7–9 and
  Alto 1 gets 10–13, and so on.
- **Late joiners** carry a remark in the final list that their number will move with the next semester's
  list.
- **Someone leaves:** their number **stays empty**, and they are marked **inactive** so they are left out of
  later prints.
- **Renumbering:** the **custodian prepares** it, and the **conductor or assistant conductor approves** it.
  The system keeps the **final list** for each semester.

## 7. Printing and Releasing Copies

1. Start from the **master copy**.
2. Take the **active members** for the semester.
3. The **conductor or assistant conductor approves** the print.
4. The system prints **one copy for each person**, each with its own tag:
   - Conductor
   - Assistant Conductor
   - every active singer
   - each accompanist

   A member holds **only one copy** of each song, and there are no extra copies.

- Copies are **reused**. A copy is printed again only when it is **lost and paid for**, or **damaged**.
- **Damaged copies:**
  - The copy's **condition** is recorded.
  - A damaged copy is **reprinted with approval**, and there is **no penalty**.
- Every **print and reprint** is recorded: **what**, **who** and **when**.
- The **system prints each copy itself**, so nothing is counted at the printer. The system counts
  **how many copies were released**.

## 8. Practices and Returns

- Copies are **collected at every practice**.
- Complete returns **do not need to be recorded**. Every copy counts as returned unless the
  custodian marks it **lost** or **damaged**.

## 9. Lost Copies and Penalty

- **Penalty: ₱20 per page.** It is a fixed amount, the same for every section.
  - Example: 2 copies of a 4-page song lost = 2 × 4 × ₱20 = **₱160**.
- Only an **active member** can be marked as having lost a copy.
- A lost copy stays **open** until one of these happens:
  - **Returned before payment:** marked returned, **no penalty**, **no reprint**.
  - **Paid:**
    - The **custodian records the payment**, and the **system generates the receipt**.
    - The case **closes**, and only then can the copy be **reprinted**.
- **The old copy turns up after payment:** nothing changes in the system. The case stays closed.
- **Unpaid at the end of the semester:**
  - The penalty **does not carry over** to the next semester.
  - It stays with the semester it happened in, and the member **cannot be cleared for that semester**
    until it is paid.
  - The system **keeps it until it is paid**, even after the semester's records change.
- The system shows **who**, **what**, **when** and **how much** for every lost copy.

## 10. Records, Logs and Reports

- **Logs:** the system records **who did what, and when**. Several people may use it at the same time.
- **Reports, exported to PDF:**
  - all copies released in the semester, and how many
  - the penalty list
- **List summaries:** a summary page for each list, so you can see at a glance what is in it. Each one
  is shown **on screen** and can be **exported to PDF**. *(Added by the team. Please confirm.)*

| Summary | What it shows |
|---|---|
| **Music catalog** | For each section, genre and box: how many songs, which languages, and which boxes are empty. |
| **Member list** | For each semester: how many members in each voice part, the copy number ranges, late joiners and inactive members. |
| **Releases and copies** | For each song and semester: copies released, lost, damaged and reprinted. |
| **Penalties** | For each semester: open and paid cases, and the total amount. |

- **No duplicate records:** an action saved twice by accident, for example by a double click, is
  recorded **only once**.
- Records are kept for the **whole semester**, and change after the semester or the summer break.

## 11. Using the System

- A **web application**, used on **laptops**.
- Built as a **Progressive Web App (PWA)**, so it can be installed on a laptop and opened like an app.
- Used **at school**, and can be opened **at home** to prepare.
- Internet at school is reliable.

## 12. Hosting and Support (the Glee Club's preferences)

- **Where it runs:**
  - first choice: the **university server**
  - second choice: a **club computer**
- **Preferred setup:** the **system's back end** on the **school server**, and the
  **screens people use** on a **cloud host**, as in *AgrisureGIS*.
- **Maintenance:** the **people who built the system** maintain it, and changes come back to them.
- **Backups:** kept by the **conductor**.

## 13. Starting the System

- The **old system was only proposed and was never used**, so there is no old data to move.
- Copies already out today, and the copy counts in the Master List, are **ignored**. Everything
  **starts fresh** in the new system.
- The system starts when the **conductor gives the go signal**.

---

## Still to Receive From the Glee Club

- The **song-numbering** files.
