jQuery(document).ready(function ($) {
  const nanoTerminal = document.querySelector("#nanoTerminal");
  const parameterName = document.querySelector("#parameterName");
  const terminalCopyButton = document.querySelector("#terminalCopyButton");
  const terminalCopyNote = document.querySelector("#terminalCopyNote");

  
  let commandBase = "> dotnet new nano";
  let commandName = "MyApplication";
  let commandSocial = "";
  let commandUnit = "";
  let commandMt = "";
  let commandDatabase = "";
  let commandUi = "";

  let terminalString = "";

  //initialize
  nanoTerminal.value = commandBase;
  parameterName.value = commandName;
  updateTerminalString();

  $("#parameterName").on("keyup", function () {
    if (this.value.length > 1) {
      commandName = this.value;
      updateTerminalString();
    }
  });

  function updateTerminalString() {
    terminalString = commandBase + " -n " + commandName + commandSocial + commandUnit + commandMt + commandDatabase + commandUi;
    nanoTerminal.innerHTML = terminalString;
  }

  terminalCopyButton.addEventListener("click", () => {
    let copiedString = terminalString.substring(2);
    navigator.clipboard.writeText(copiedString)
    terminalCopyNote.style.display = 'block';

    // Hide the div after 1 second
    setTimeout(() => {
        terminalCopyNote.style.display = 'none';
    }, 1000);
  });

  // Solution Options
  const unitCheckbox = document.querySelector("#unitCheckbox");
  const authCheckbox = document.querySelector("#authCheckbox");

  authCheckbox.addEventListener("click", () => {
    commandSocial = authCheckbox.checked ? " -s" : "";
    updateTerminalString();
  });
  unitCheckbox.addEventListener("click", () => {
    commandUnit = unitCheckbox.checked ? " --unit" : "";
    updateTerminalString();
  });

  // Multi-tenant Options
  const mtButtons = [...document.querySelectorAll(".mt-option")];
  mtButtons.forEach((item) => {
    item.addEventListener("click", () => {
      mtButtons.forEach((b) => {
        b.classList.remove("active");
      });
      item.classList.add("active");

      switch (item.value) {
        case "mtm":
          commandMt = "";
          break;
        case "mts":
          commandMt = " -m singledb";
          break;
        case "single":
          commandMt = " -m singletenant";
          break;
      }
      updateTerminalString();
    });
  });

  // Database Options
  const databaseButtons = [...document.querySelectorAll(".database-option")];
  databaseButtons.forEach((item) => {
    item.addEventListener("click", () => {
      databaseButtons.forEach((b) => {
        b.classList.remove("active");
      });
      item.classList.add("active");

      switch (item.value) {
        case "sqlserver":
          commandDatabase = "";
          break;
        case "mysql":
            commandDatabase = " -d mysql";
          break;
        case "postgre":
            commandDatabase = " -d postgre";
          break;
        case "mongo":
            commandDatabase = " -d mongo";
          break;
      }
      updateTerminalString();
    });
  });

  // UI Options
  const uiButtons = [...document.querySelectorAll(".ui-option")];
  uiButtons.forEach((item) => {
    item.addEventListener("click", () => {
      uiButtons.forEach((b) => {
        b.classList.remove("active");
      });
      item.classList.add("active");

      switch (item.value) {
        case "spa":
          commandDatabase = "";
          break;
        case "razor":
            commandDatabase = " -ui razor";
          break;
       
      }
      updateTerminalString();
    });
  });
});
